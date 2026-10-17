@extends('layouts.app')
@section('title', 'Schedule a class')
@section('section', 'Class sessions')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">PLAN A CLASS <span class="eyebrow-line"></span></div>
        <h1>Schedule a <span>class session.</span></h1>
        <p class="page-subtitle">Create a dated session, assign a faculty member, and keep attendance tied to the right class.</p>
    </div>
    <div class="heading-actions"><a class="btn btn-secondary" href="{{ route('sessions.index') }}">← Back to sessions</a></div>
</div>

@if($errors->any())
    <div class="cp-flash cp-flash-error" role="alert">
        <strong>Review the form before saving.</strong>
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

@if($subjects->isEmpty() || $facultyMembers->isEmpty())
    <div class="cp-flash cp-flash-error" role="alert">
        <strong>Setup required.</strong>
        The system needs at least one active subject and an available faculty account before you can schedule a class.
    </div>
@endif

<section class="panel session-create-panel">
    <div class="panel-heading">
        <div><h2>Session details</h2><p>All fields marked required must be completed.</p></div>
        <span class="subtle-pill">{{ auth()->user()->role === 'admin' ? 'Admin scheduling' : 'Faculty scheduling' }}</span>
    </div>

    <form method="POST" action="{{ route('sessions.store') }}" class="session-create-form">
        @csrf

        <div class="form-grid">
            <div class="form-field field-wide">
                <label for="subject_id">Subject <span>*</span></label>
                <select id="subject_id" name="subject_id" required {{ $subjects->isEmpty() ? 'disabled' : '' }}>
                    <option value="">Choose a subject</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>
                            {{ $subject->code }} — {{ $subject->name }} (Semester {{ $subject->semester }})
                        </option>
                    @endforeach
                </select>
                @error('subject_id')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="form-field field-wide">
                <label for="faculty_user_id">Assigned faculty <span>*</span></label>
                <select id="faculty_user_id" name="faculty_user_id" required {{ $facultyMembers->isEmpty() ? 'disabled' : '' }}>
                    <option value="">Choose a faculty member</option>
                    @foreach($facultyMembers as $member)
                        <option value="{{ $member->id }}" @selected(old('faculty_user_id') == $member->id)>{{ $member->name }} — {{ $member->email }}</option>
                    @endforeach
                </select>
                @error('faculty_user_id')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            @else
            <div class="form-field field-wide">
                <label>Assigned faculty</label>
                <div class="session-create-note" style="margin-top:0"><span>✓</span><p>This session will be assigned to <strong>{{ auth()->user()->name }}</strong>. Faculty can only schedule classes under their own account.</p></div>
            </div>
            @endif

            <div class="form-field">
                <label for="session_date">Class date <span>*</span></label>
                <input id="session_date" name="session_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('session_date', now()->toDateString()) }}" required>
                @error('session_date')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-field">
                <label for="topic">Class topic</label>
                <input id="topic" name="topic" type="text" maxlength="180" value="{{ old('topic') }}" placeholder="e.g. Database normalization">
                @error('topic')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-field">
                <label for="starts_at">Start time <span>*</span></label>
                <input id="starts_at" name="starts_at" type="time" value="{{ old('starts_at', '09:00') }}" required>
                @error('starts_at')<small class="field-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-field">
                <label for="ends_at">End time <span>*</span></label>
                <input id="ends_at" name="ends_at" type="time" value="{{ old('ends_at', '10:00') }}" required>
                @error('ends_at')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>

        <div class="session-create-note"><span>✦</span><p>New sessions are saved with <strong>Scheduled</strong> status. Attendance records are created when the faculty marks the register.</p></div>

        <div class="session-create-footer">
            <a class="btn btn-secondary" href="{{ route('sessions.index') }}">Cancel</a>
            <button class="btn btn-primary" type="submit" {{ $subjects->isEmpty() || $facultyMembers->isEmpty() ? 'disabled' : '' }}>Create session <span>→</span></button>
        </div>
    </form>
</section>

<div class="prototype-warning"><span>ⓘ</span><p><strong>Scheduling rule:</strong> The same subject cannot have two sessions with the same date and start time. New sessions can be scheduled for today or a future date.</p></div>
@endsection
