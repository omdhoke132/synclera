<?php

namespace App\Http\Controllers;

use App\Models\AttendanceCorrectionRequest;
use App\Models\AttendanceRecord;
use App\Models\ClassSession;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function index(): View
    {
        $student = auth()->user()->studentProfile;
        abort_unless($student, 404, 'No student profile is linked to this account.');

        $records = AttendanceRecord::query()
            ->with(['classSession.subject'])
            ->where('student_id', $student->id)
            ->get();

        $counted = $records->whereIn('status', ['present', 'late', 'absent']);
        $attended = $counted->whereIn('status', ['present', 'late'])->count();
        $overallRate = $counted->isNotEmpty() ? round($attended / $counted->count() * 100, 1) : null;

        $subjectRows = $student->subjects()->orderBy('name')->get()->map(function ($subject) use ($records) {
            $subjectRecords = $records->filter(fn ($record) => $record->classSession && $record->classSession->subject_id === $subject->id);
            $subjectCounted = $subjectRecords->whereIn('status', ['present', 'late', 'absent']);
            $subjectAttended = $subjectCounted->whereIn('status', ['present', 'late'])->count();
            $total = $subjectCounted->count();
            $target = (int) $subject->required_attendance_percent;
            $rate = $total > 0 ? round($subjectAttended / $total * 100, 1) : null;
            $needed = ($rate !== null && $rate < $target)
                ? max(0, (int) ceil(($target * $total - 100 * $subjectAttended) / (100 - $target)))
                : 0;

            return [
                'subject' => $subject,
                'attended' => $subjectAttended,
                'total' => $total,
                'target' => $target,
                'rate' => $rate,
                'needed' => $needed,
            ];
        });

        $recentRecords = $records->sortByDesc(fn ($record) => $record->marked_at?->timestamp ?? $record->created_at?->timestamp ?? 0)->take(8);
        $subjectIds = $student->subjects()->pluck('subjects.id');
        $upcomingSessions = ClassSession::query()->with(['subject', 'faculty'])->whereIn('subject_id', $subjectIds)
            ->whereDate('session_date', '>=', now()->toDateString())->where('status', 'scheduled')
            ->orderBy('session_date')->orderBy('starts_at')->take(6)->get();
        $pendingCorrectionCount = AttendanceCorrectionRequest::query()->where('student_id', $student->id)->where('status', 'pending')->count();

        return view('student.dashboard', [
            'student' => $student,
            'overallRate' => $overallRate,
            'attendedCount' => $attended,
            'countedCount' => $counted->count(),
            'subjectRows' => $subjectRows,
            'recentRecords' => $recentRecords,
            'upcomingSessions' => $upcomingSessions,
            'pendingCorrectionCount' => $pendingCorrectionCount,
            'atRiskCount' => $subjectRows->filter(fn ($row) => $row['rate'] !== null && $row['rate'] < $row['target'])->count(),
        ]);
    }
}
