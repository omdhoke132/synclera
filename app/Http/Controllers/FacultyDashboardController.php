<?php
namespace App\Http\Controllers;
use App\Models\AttendanceRecord;
use App\Models\ClassSession;
use Illuminate\View\View;
class FacultyDashboardController extends Controller
{
    public function index(): View
    {
        $facultyId=(int)auth()->id();
        $sessionsQuery=ClassSession::query()->where('faculty_user_id',$facultyId);
        $sessionIds=(clone $sessionsQuery)->select('id');
        $records=AttendanceRecord::query()->whereIn('class_session_id',$sessionIds)->whereIn('status',['present','late','absent'])->get();
        $attended=$records->whereIn('status',['present','late'])->count();
        $rate=$records->isNotEmpty()?round($attended/$records->count()*100,1):null;
        $studentCount=AttendanceRecord::query()->whereIn('class_session_id',$sessionIds)->distinct('student_id')->count('student_id');
        $sessions=ClassSession::query()->with('subject')->withCount('attendanceRecords')->where('faculty_user_id',$facultyId)->orderByDesc('session_date')->orderByDesc('starts_at')->take(8)->get();
        $upcomingSessions=ClassSession::query()->with('subject')->where('faculty_user_id',$facultyId)->whereDate('session_date','>=',now()->toDateString())->where('status','scheduled')->orderBy('session_date')->orderBy('starts_at')->take(6)->get();
        $attendanceRows=AttendanceRecord::query()->with('student.user')->whereIn('class_session_id',$sessionIds)->whereIn('status',['present','late','absent'])->get()->groupBy('student_id')
            ->map(function($items){$student=$items->first()?->student;if(!$student)return null;$total=$items->count();$present=$items->whereIn('status',['present','late'])->count();return ['student'=>$student,'attended'=>$present,'total'=>$total,'rate'=>$total?round($present/$total*100,1):null];})
            ->filter(fn($row)=>$row&&$row['rate']!==null&&$row['rate']<75)->sortBy('rate')->take(8)->values();
        return view('faculty.dashboard',['sessionsCount'=>(clone $sessionsQuery)->count(),'studentCount'=>$studentCount,'averageAttendance'=>$rate,'sessions'=>$sessions,'upcomingSessions'=>$upcomingSessions,'attendanceRows'=>$attendanceRows]);
    }
}