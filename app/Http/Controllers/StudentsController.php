<?php

namespace App\Http\Controllers;

use App\Models\ClassSession;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = Student::query()->with('user')->withCount([
            'attendanceRecords as attended_count' => fn ($query) => $query->whereIn('status', ['present', 'late']),
            'attendanceRecords as counted_count' => fn ($query) => $query->whereIn('status', ['present', 'late', 'absent']),
        ])->where('status', 'active');

        if ($request->user()->role === 'faculty') {
            $assignedSubjectIds = ClassSession::query()
                ->where('faculty_user_id', $request->user()->id)
                ->select('subject_id')->distinct();
            $query->whereHas('subjects', fn ($subjects) => $subjects->whereIn('subjects.id', $assignedSubjectIds));
        }

        $students = $query->when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('student_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
            });
        })->orderBy('student_code')->paginate(12)->withQueryString();

        return view('students.index', compact('students', 'search'));
    }
}
