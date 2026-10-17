<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        if (! in_array($status, ['all', 'active', 'inactive'], true)) {
            $status = 'all';
        }

        $students = Student::query()
            ->with(['user', 'subjects'])
            ->withCount('attendanceRecords')
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('student_code', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search): void {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('student_code')
            ->paginate(12)
            ->withQueryString();

        return view('admin.students.index', compact('students', 'search', 'status'));
    }

    public function create(): View
    {
        $student = new Student(['department' => 'BCA', 'semester' => 1, 'section' => 'A', 'status' => 'active']);
        $student->setRelation('user', new User());
        $subjects = Subject::query()->where('is_active', true)->orderBy('semester')->orderBy('name')->get();
        $selectedSubjectIds = [];
        $isEditing = false;

        return view('admin.students.form', compact('student', 'subjects', 'selectedSubjectIds', 'isEditing'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'student_code' => ['required', 'string', 'max:32', 'unique:students,student_code'],
            'department' => ['required', 'string', 'max:100'],
            'semester' => ['required', 'integer', 'between:1,12'],
            'section' => ['required', 'string', 'max:10'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'subject_ids' => ['nullable', 'array'],
            'subject_ids.*' => ['integer', Rule::exists('subjects', 'id')->where(fn ($query) => $query->where('is_active', true))],
        ]);

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'password' => $validated['password'],
                'role' => 'student',
            ]);

            $student = Student::create([
                'user_id' => $user->id,
                'student_code' => strtoupper(trim($validated['student_code'])),
                'department' => $validated['department'],
                'semester' => $validated['semester'],
                'section' => strtoupper(trim($validated['section'])),
                'status' => $validated['status'],
            ]);

            $student->subjects()->sync($validated['subject_ids'] ?? []);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student account and profile created successfully. Share the temporary password privately with the student.');
    }

    public function edit(Student $student): View
    {
        $student->load(['user', 'subjects']);
        $subjects = Subject::query()->where('is_active', true)->orderBy('semester')->orderBy('name')->get();
        $selectedSubjectIds = $student->subjects->pluck('id')->map(fn ($id) => (int) $id)->all();
        $isEditing = true;

        return view('admin.students.form', compact('student', 'subjects', 'selectedSubjectIds', 'isEditing'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->load('user');
        if (! $student->user) {
            return redirect()->route('admin.students.edit', $student)
                ->withErrors(['account' => 'This student has no linked login account. Create or link the account before editing this profile.']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->user->id)],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
            'student_code' => ['required', 'string', 'max:32', Rule::unique('students', 'student_code')->ignore($student->id)],
            'department' => ['required', 'string', 'max:100'],
            'semester' => ['required', 'integer', 'between:1,12'],
            'section' => ['required', 'string', 'max:10'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'subject_ids' => ['nullable', 'array'],
            'subject_ids.*' => ['integer', Rule::exists('subjects', 'id')->where(fn ($query) => $query->where('is_active', true))],
        ]);

        DB::transaction(function () use ($validated, $student): void {
            $student->user->name = $validated['name'];
            $student->user->email = strtolower($validated['email']);
            if (! empty($validated['password'])) {
                $student->user->password = $validated['password'];
            }
            $student->user->save();

            $student->update([
                'student_code' => strtoupper(trim($validated['student_code'])),
                'department' => $validated['department'],
                'semester' => $validated['semester'],
                'section' => strtoupper(trim($validated['section'])),
                'status' => $validated['status'],
            ]);
            $student->subjects()->sync($validated['subject_ids'] ?? []);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student profile updated.');
    }

    public function toggleStatus(Student $student): RedirectResponse
    {
        $student->status = $student->status === 'active' ? 'inactive' : 'active';
        $student->save();

        return redirect()->route('admin.students.index')->with(
            'success',
            $student->status === 'active'
                ? 'Student profile reactivated. Attendance history was preserved.'
                : 'Student profile deactivated. Attendance history was preserved.'
        );
    }
}
