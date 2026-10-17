<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassSession extends Model
{
    use HasFactory;

    protected $fillable = ['subject_id', 'faculty_user_id', 'session_date', 'starts_at', 'ends_at', 'topic', 'status'];
    protected function casts(): array { return ['session_date' => 'date']; }

    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function faculty(): BelongsTo { return $this->belongsTo(User::class, 'faculty_user_id'); }
    public function attendanceRecords(): HasMany { return $this->hasMany(AttendanceRecord::class); }
}
