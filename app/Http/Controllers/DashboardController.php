<?php

namespace App\Http\Controllers;

use App\Models\ClassSession;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $students = Student::query()->where('status', 'active')->with(['user'])->withCount([
            'attendanceRecords as attended_count' => fn ($query) => $query->whereIn('status', ['present', 'late']),
            'attendanceRecords as counted_count' => fn ($query) => $query->whereIn('status', ['present', 'late', 'absent']),
        ])->get()->map(function ($student) {
            $student->attendance_percent = $student->counted_count > 0
                ? round(($student->attended_count / $student->counted_count) * 100)
                : null;
            return $student;
        });

        $rates = $students->pluck('attendance_percent')->filter(fn ($rate) => $rate !== null);
        $weeklyTrend = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->startOfDay()->subDays($daysAgo);
            $records = ClassSession::query()->whereDate('session_date', $date)->with('attendanceRecords')->get()->flatMap->attendanceRecords;
            $counted = $records->whereIn('status', ['present', 'late', 'absent']);
            $present = $counted->whereIn('status', ['present', 'late'])->count();
            return ['label' => $date->format('D'), 'rate' => $counted->count() ? round($present / $counted->count() * 100) : 0, 'has_data' => $counted->isNotEmpty()];
        });

        return view('dashboard', [
            'studentsCount' => $students->count(),
            'subjectsCount' => Subject::query()->where('is_active', true)->count(),
            'classesThisMonth' => ClassSession::query()->where('status', 'completed')->whereMonth('session_date', now()->month)->whereYear('session_date', now()->year)->count(),
            'averageAttendance' => $rates->isNotEmpty() ? round($rates->avg()) : null,
            'atRiskCount' => $students->filter(fn ($student) => $student->attendance_percent !== null && $student->attendance_percent < 75)->count(),
            'atRiskStudents' => $students->filter(fn ($student) => $student->attendance_percent !== null && $student->attendance_percent < 75)->sortBy('attendance_percent')->take(5),
            'recentSessions' => ClassSession::query()->with(['subject', 'faculty'])->withCount('attendanceRecords')->orderByDesc('session_date')->orderByDesc('starts_at')->take(5)->get(),
            'weeklyTrend' => $weeklyTrend,
        ]);
    }
}
