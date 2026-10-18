<?php
namespace App\Http\Controllers;
use App\Models\AttendanceCorrectionRequest;
use App\Models\AttendanceRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class AttendanceCorrectionController extends Controller {
 public function index(Request $request): View {
  $student=$request->user()->studentProfile; abort_unless($student,404,'No student profile is linked to this account.');
  $requests=AttendanceCorrectionRequest::query()->with(['attendanceRecord.classSession.subject','reviewer'])->where('student_id',$student->id)->orderByDesc('created_at')->paginate(12);
  return view('student.corrections.index',compact('requests'));
 }
 public function create(Request $request,AttendanceRecord $attendanceRecord): View {
  $student=$request->user()->studentProfile; abort_unless($student&&(int)$attendanceRecord->student_id===(int)$student->id,404);
  $attendanceRecord->load('classSession.subject');
  $pendingRequest=AttendanceCorrectionRequest::query()->where('attendance_record_id',$attendanceRecord->id)->where('student_id',$student->id)->where('status','pending')->exists();
  return view('student.corrections.create',compact('attendanceRecord','pendingRequest'));
 }
 public function store(Request $request,AttendanceRecord $attendanceRecord): RedirectResponse {
  $student=$request->user()->studentProfile; abort_unless($student&&(int)$attendanceRecord->student_id===(int)$student->id,404);
  $v=$request->validate(['requested_status'=>['required',Rule::in(['present','late','absent'])],'reason'=>['required','string','min:10','max:500']]);
  if($v['requested_status']===$attendanceRecord->status)return back()->withErrors(['requested_status'=>'Choose a status different from the saved mark.'])->withInput();
  if(AttendanceCorrectionRequest::query()->where('attendance_record_id',$attendanceRecord->id)->where('student_id',$student->id)->where('status','pending')->exists())return redirect()->route('student.corrections.index')->withErrors(['request'=>'A request for this mark is already awaiting review.']);
  AttendanceCorrectionRequest::query()->create(['attendance_record_id'=>$attendanceRecord->id,'student_id'=>$student->id,'previous_status'=>$attendanceRecord->status,'requested_status'=>$v['requested_status'],'reason'=>trim($v['reason']),'status'=>'pending']);
  return redirect()->route('student.corrections.index')->with('status','Correction request submitted. The mark stays unchanged until approved.');
 }
}