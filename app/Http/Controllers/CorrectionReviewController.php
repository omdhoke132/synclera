<?php
namespace App\Http\Controllers;
use App\Models\AttendanceCorrectionRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class CorrectionReviewController extends Controller {
 private function scoped(Request $request): Builder {
  $q=AttendanceCorrectionRequest::query();
  if($request->user()->role==='faculty')$q->whereHas('attendanceRecord.classSession',fn(Builder $s)=>$s->where('faculty_user_id',$request->user()->id));
  return $q;
 }
 public function index(Request $request): View {
  $status=(string)$request->query('status','pending');if(!in_array($status,['pending','approved','rejected','all'],true))$status='pending';
  $base=$this->scoped($request);$counts=['pending'=>(clone $base)->where('status','pending')->count(),'approved'=>(clone $base)->where('status','approved')->count(),'rejected'=>(clone $base)->where('status','rejected')->count()];
  $requests=(clone $base)->with(['student.user','attendanceRecord.classSession.subject','reviewer'])->when($status!=='all',fn(Builder $q)=>$q->where('status',$status))->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")->orderByDesc('created_at')->paginate(12)->withQueryString();
  return view('corrections.index',compact('requests','status','counts'));
 }
 public function update(Request $request,AttendanceCorrectionRequest $correctionRequest): RedirectResponse {
  $correctionRequest->load(['attendanceRecord.classSession']);
  if($request->user()->role==='faculty')abort_unless($correctionRequest->attendanceRecord&&(int)$correctionRequest->attendanceRecord->classSession?->faculty_user_id===(int)$request->user()->id,404);
  if($correctionRequest->status!=='pending')return redirect()->route('corrections.index')->withErrors(['request'=>'This request has already been reviewed.']);
  $v=$request->validate(['decision'=>['required',Rule::in(['approved','rejected'])],'review_note'=>['nullable','string','max:500']]);
  DB::transaction(function()use($request,$correctionRequest,$v):void{
   if($v['decision']==='approved'){$record=$correctionRequest->attendanceRecord;$record->status=$correctionRequest->requested_status;$record->marked_by=$request->user()->id;$record->marked_at=now();$record->save();}
   $correctionRequest->status=$v['decision'];$correctionRequest->reviewed_by=$request->user()->id;$correctionRequest->review_note=isset($v['review_note'])?trim($v['review_note']):null;$correctionRequest->reviewed_at=now();$correctionRequest->save();
  });
  return redirect()->route('corrections.index')->with('status',$v['decision']==='approved'?'Correction approved and attendance updated.':'Request rejected; the original mark was preserved.');
 }
}