@extends('layouts.app')
@section('title', $isEditing ? 'Edit student' : 'Add student')
@section('section', 'Manage students')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">ADMIN WORKSPACE <span class="eyebrow-line"></span></div>
        <h1>{{ $isEditing ? 'Edit student' : 'Add a student' }}<span>.</span></h1>
        <p class="page-subtitle">{{ $isEditing ? 'Update the student profile, account details, and subject enrolments.' : 'Create a student account and link it to the right academic records.' }}</p>
    </div>
    <div class="heading-actions"><a class="btn btn-secondary" href="{{ route('admin.students.index') }}">← Back to students</a></div>
</div>

@if($errors->any())
    <div class="cp-flash cp-flash-error" role="alert"><strong>Could not save the student yet.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<section class="panel student-form-panel">
    <div class="panel-heading"><div><h2>Student details</h2><p>Fields marked * are required. Changes are saved to the local Synclera database.</p></div></div>
    <form method="post" action="{{ $isEditing ? route('admin.students.update', $student) : route('admin.students.store') }}" class="student-admin-form">
        @csrf
        @if($isEditing) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-field"><label for="name">Full name <span>*</span></label><input id="name" name="name" value="{{ old('name', $student->user?->name) }}" maxlength="150" required autocomplete="name">@error('name')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="email">Login email <span>*</span></label><input id="email" type="email" name="email" value="{{ old('email', $student->user?->email) }}" maxlength="255" required autocomplete="email">@error('email')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="student_code">Student ID / roll number <span>*</span></label><input id="student_code" name="student_code" value="{{ old('student_code', $student->student_code) }}" maxlength="32" required>@error('student_code')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="department">Department <span>*</span></label><input id="department" name="department" value="{{ old('department', $student->department ?? 'BCA') }}" maxlength="100" required>@error('department')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="semester">Semester <span>*</span></label><select id="semester" name="semester" required>@for($semester = 1; $semester <= 12; $semester++)<option value="{{ $semester }}" @selected((string) old('semester', $student->semester ?? 1) === (string) $semester)>Semester {{ $semester }}</option>@endfor</select>@error('semester')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="section">Section <span>*</span></label><input id="section" name="section" value="{{ old('section', $student->section ?? 'A') }}" maxlength="10" required>@error('section')<small class="field-error">{{ $message }}</small>@enderror</div>
            <div class="form-field"><label for="status">Profile status <span>*</span></label><select id="status" name="status" required><option value="active" @selected(old('status', $student->status ?? 'active') === 'active')>Active</option><option value="inactive" @selected(old('status', $student->status ?? 'active') === 'inactive')>Inactive</option></select>@error('status')<small class="field-error">{{ $message }}</small>@enderror</div>
            @if(!$isEditing)
                <div class="form-field"><label for="password">Temporary password <span>*</span></label><input id="password" type="password" name="password" minlength="12" autocomplete="new-password" required><small class="field-help">Use at least 12 characters. Share it privately with the student.</small>@error('password')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="form-field"><label for="password_confirmation">Confirm temporary password <span>*</span></label><input id="password_confirmation" type="password" name="password_confirmation" minlength="12" autocomplete="new-password" required></div>
            @else
                <div class="form-field"><label for="password">Reset password (optional)</label><input id="password" type="password" name="password" minlength="12" autocomplete="new-password"><small class="field-help">Leave blank to keep the current password. If entered, use at least 12 characters.</small>@error('password')<small class="field-error">{{ $message }}</small>@enderror</div>
                <div class="form-field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="12" autocomplete="new-password"></div>
            @endif
        </div>

        <div class="subject-picker">
            <div class="subject-picker-heading"><h3>Subject enrolments</h3><p>Choose active subjects that belong to this student's study plan.</p></div>
            @if($subjects->isEmpty())
                <div class="empty-state">No active subjects are available yet. Add/activate subjects in the database before assigning enrolments.</div>
            @else
                <div class="subject-checkbox-grid">
                    @foreach($subjects as $subject)
                        <label class="subject-checkbox-card"><input type="checkbox" name="subject_ids[]" value="{{ $subject->id }}" @checked(in_array((int) $subject->id, array_map('intval', old('subject_ids', $selectedSubjectIds))))><span><strong>{{ $subject->name }}</strong><small>{{ $subject->code }} · Semester {{ $subject->semester }} · Target {{ $subject->required_attendance_percent }}%</small></span></label>
                    @endforeach
                </div>
            @endif
            @error('subject_ids')<small class="field-error">{{ $message }}</small>@enderror
            @error('subject_ids.*')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="student-form-footer"><a class="btn btn-secondary" href="{{ route('admin.students.index') }}">Cancel</a><button class="btn btn-primary" type="submit">{{ $isEditing ? 'Save changes' : 'Create student account' }} <span>→</span></button></div>
    </form>
</section>
@endsection
