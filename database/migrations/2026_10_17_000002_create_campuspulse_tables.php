<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('student_code', 32)->unique();
            $table->string('department', 100)->default('BCA');
            $table->unsignedTinyInteger('semester')->default(1);
            $table->string('section', 10)->default('A');
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name', 150);
            $table->string('department', 100)->default('BCA');
            $table->unsignedTinyInteger('semester')->default(1);
            $table->unsignedTinyInteger('required_attendance_percent')->default(75);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('subject_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['student_id', 'subject_id']);
        });

        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('faculty_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('session_date')->index();
            $table->time('starts_at');
            $table->time('ends_at')->nullable();
            $table->string('topic', 180)->nullable();
            $table->string('status', 20)->default('completed')->index();
            $table->timestamps();
            $table->unique(['subject_id', 'session_date', 'starts_at']);
        });

        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_session_id')->constrained('class_sessions')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('present')->index();
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('marked_at')->nullable();
            $table->string('note', 500)->nullable();
            $table->timestamps();
            $table->unique(['class_session_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('class_sessions');
        Schema::dropIfExists('subject_enrollments');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('students');
    }
};
