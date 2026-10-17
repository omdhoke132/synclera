<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRecord extends Model
{
    use HasFactory;

    protected $fillable = ['class_session_id', 'student_id', 'status', 'marked_by', 'marked_at', 'note'];
    protected function casts(): array { return ['marked_at' => 'datetime']; }

    public function classSession(): BelongsTo { return $this->belongsTo(ClassSession::class); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function marker(): BelongsTo { return $this->belongsTo(User::class, 'marked_by'); }
}
