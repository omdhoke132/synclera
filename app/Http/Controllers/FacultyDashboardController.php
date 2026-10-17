<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\ClassSession;
use App\Models\Student;
use Illuminate\View\View;

class FacultyDashboardController extends Controller
{
    public function index(): View
    {
        $facultyId = auth()->id();
        $sessionsQuery = ClassSession::query()->where('faculty_user_id', $facultyId);
        $sessionIds = (clone $sessionsQuery)->select('id');
        $records = AttendanceRecord::query()
            ->whereIn('class_session_id', $sessionIds)
            ->whereIn('status', ['present', 'late', 'absent'])
            ->get();
        $present = $records->whereIn('status', ['present', 'late'])->count();
        $rate = $records->isNotEmpty() ? round($present / $records->count() * 100) : null;
        $studentCount = AttendanceRecord::query()
            ->whereIn('class_session_id', $sessionIds)
            ->distinct('student_id')->count('student_id');

        $sessions = ClassSession::query()
            ->with('subject')
            ->withCount('attendanceRecords')
            ->where('faculty_user_id', $facultyId)
            ->orderByDesc('session_date')->orderByDesc('starts_at')
            ->take(8)->get();

        return view('faculty.dashboard', [
            'sessionsCount' => (clone $sessionsQuery)->count(),
            'studentCount' => $studentCount,
            'averageAttendance' => $rate,
            'sessions' => $sessions,
        ]);
    }
}
