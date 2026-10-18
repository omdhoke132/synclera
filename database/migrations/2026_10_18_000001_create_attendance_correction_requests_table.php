<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('attendance_correction_requests',function(Blueprint $table):void {
  $table->id(); $table->foreignId('attendance_record_id')->constrained('attendance_records')->cascadeOnDelete();
  $table->foreignId('student_id')->constrained()->cascadeOnDelete();
  $table->string('previous_status',20); $table->string('requested_status',20); $table->string('reason',500);
  $table->string('status',20)->default('pending')->index(); $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
  $table->string('review_note',500)->nullable(); $table->timestamp('reviewed_at')->nullable(); $table->timestamps();
  $table->index(['student_id','status']); $table->index(['status','created_at']);
 }); }
 public function down(): void { Schema::dropIfExists('attendance_correction_requests'); }
};