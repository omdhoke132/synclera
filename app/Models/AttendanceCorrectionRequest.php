<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class AttendanceCorrectionRequest extends Model {
 use HasFactory;
 protected $fillable=['attendance_record_id','student_id','previous_status','requested_status','reason','status','reviewed_by','review_note','reviewed_at'];
 protected function casts(): array { return ['reviewed_at'=>'datetime']; }
 public function student(): BelongsTo { return $this->belongsTo(Student::class); }
 public function attendanceRecord(): BelongsTo { return $this->belongsTo(AttendanceRecord::class); }
 public function reviewer(): BelongsTo { return $this->belongsTo(User::class,'reviewed_by'); }
}