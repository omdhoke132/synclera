<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\ClassSession;
use App\Models\Subject;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SessionsController extends Controller
{
    public function index(Request $request): View
    {
        $query = ClassSession::query()
            ->with(['subject', 'faculty'])
            ->withCount('attendanceRecords');

        if ($request->user()->role === 'faculty') {
            $query->where('faculty_user_id', $request->user()->id);
        }

        $sessions = $query
            ->orderByDesc('session_date')
            ->orderByDesc('starts_at')
            ->paginate(15)
            ->withQueryString();

        return view('sessions.index', compact('sessions'));
    }

    public function create(Request $request): View
    {
        $subjects = Subject::query()
            ->where('is_active', true)
            ->orderBy('semester')
            ->orderBy('name')
            ->get();

        $facultyMembers = $request->user()->role === 'faculty'
            ? collect([$request->user()])
            : User::query()->where('role', 'faculty')->where('is_active', true)->orderBy('name')->get(['id', 'name', 'email']);

        return view('sessions.create', compact('subjects', 'facultyMembers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rules = [
            'subject_id' => [
                'required', 'integer',
                Rule::exists('subjects', 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'session_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
            'topic' => ['nullable', 'string', 'max:180'],
        ];

        if ($user->role === 'admin') {
            $rules['faculty_user_id'] = [
                'required', 'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'faculty')->where('is_active', true)),
            ];
        }

        $validated = $request->validate($rules, [
            'session_date.after_or_equal' => 'Choose today or a future date for a new scheduled class.',
            'ends_at.after' => 'The end time must be later than the start time.',
        ]);

        // Faculty always create sessions assigned to themselves; they cannot post another faculty ID.
        $facultyUserId = $user->role === 'faculty' ? (int) $user->id : (int) $validated['faculty_user_id'];
        $startTime = $validated['starts_at'] . ':00';
        $endTime = $validated['ends_at'] . ':00';

        $duplicate = ClassSession::query()
            ->where('subject_id', $validated['subject_id'])
            ->whereDate('session_date', $validated['session_date'])
            ->where('starts_at', $startTime)
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'starts_at' => 'A session for this subject is already scheduled at that date and start time.',
            ]);
        }

        try {
            ClassSession::query()->create([
                'subject_id' => $validated['subject_id'],
                'faculty_user_id' => $facultyUserId,
                'session_date' => $validated['session_date'],
                'starts_at' => $startTime,
                'ends_at' => $endTime,
                'topic' => $validated['topic'] ?? null,
                'status' => 'scheduled',
            ]);
        } catch (\Illuminate\Database\QueryException $exception) {
            if ((string) $exception->getCode() === '23000') {
                throw ValidationException::withMessages([
                    'starts_at' => 'A session for this subject is already scheduled at that date and start time.',
                ]);
            }
            throw $exception;
        }

        return redirect()->route('sessions.index')->with('status', 'Class session scheduled successfully.');
    }

    public function attendance(Request $request, ClassSession $classSession): View
    {
        $this->ensureCanManageSession($request, $classSession);

        $classSession->load(['subject.students.user', 'faculty']);
        $students = $classSession->subject->students
            ->sortBy('student_code')
            ->values();

        $recordsByStudent = AttendanceRecord::query()
            ->where('class_session_id', $classSession->id)
            ->get()
            ->keyBy('student_id');

        return view('sessions.attendance', [
            'session' => $classSession,
            'students' => $students,
            'recordsByStudent' => $recordsByStudent,
        ]);
    }

    public function updateAttendance(Request $request, ClassSession $classSession): RedirectResponse
    {
        $this->ensureCanManageSession($request, $classSession);

        $validated = $request->validate([
            'attendance' => ['required', 'array', 'min:1'],
            'attendance.*' => ['required', 'in:present,late,absent'],
        ]);

        $subject = $classSession->subject()->firstOrFail();
        $enrolledIds = $subject->students()->pluck('students.id')
            ->map(static fn ($id) => (int) $id)
            ->all();
        $submittedIds = array_map('intval', array_keys($validated['attendance']));

        sort($enrolledIds);
        sort($submittedIds);

        if ($enrolledIds !== $submittedIds) {
            throw ValidationException::withMessages([
                'attendance' => 'Attendance must be submitted for every student enrolled in this subject. Refresh the page and try again.',
            ]);
        }

        $timestamp = now();
        $attendanceRows = [];

        foreach ($validated['attendance'] as $studentId => $status) {
            $attendanceRows[] = [
                'class_session_id' => $classSession->id,
                'student_id' => (int) $studentId,
                'status' => $status,
                'marked_by' => $request->user()->id,
                'marked_at' => $timestamp,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        DB::table('attendance_records')->upsert(
            $attendanceRows,
            ['class_session_id', 'student_id'],
            ['status', 'marked_by', 'marked_at', 'updated_at']
        );

        return redirect()
            ->route('sessions.attendance', $classSession)
            ->with('status', 'Attendance saved successfully. Student totals and reports will use these updated records.');
    }

    private function ensureCanManageSession(Request $request, ClassSession $classSession): void
    {
        $user = $request->user();

        abort_unless(
            $user && (
                $user->role === 'admin'
                || ($user->role === 'faculty' && (int) $classSession->faculty_user_id === (int) $user->id)
            ),
            403,
            'You do not have permission to manage attendance for this class session.'
        );
    }
}
