@extends('layouts.app')
@section('title', $isEditing ? 'Edit subject' : 'Add subject')
@section('section', 'Subject management')
@section('content')
@php($isAdmin = auth()->user()->role === 'admin')
<div class="page-heading">
    <div>
        <div class="eyebrow">ACADEMIC WORKSPACE <span class="eyebrow-line"></span></div>
        <h1>{{ $isEditing ? 'Edit' : 'Add a new' }} <span>subject.</span></h1>
        <p class="page-subtitle">Keep subject details and attendance targets consistent across the academic workspace.</p>
    </div>
    <div class="heading-actions"><a class="btn btn-secondary" href="{{ route('subjects.manage.index') }}">← Back to subjects</a></div>
</div>

@if($errors->any())<div class="cp-flash cp-flash-error" role="alert"><strong>Please correct the following.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

<section class="panel subject-form-panel">
    <div class="panel-heading"><div><h2>Subject details</h2><p>Codes must be unique. Existing sessions and attendance records remain linked to this subject.</p></div><span class="subtle-pill">{{ $isEditing ? 'Update record' : 'New record' }}</span></div>
    <form class="subject-form" method="post" action="{{ $isEditing ? route('subjects.manage.update', $subject) : route('subjects.manage.store') }}">
        @csrf
        @if($isEditing) @method('PUT') @endif
        <div class="subject-form-grid">
            <div class="form-field">
                <label for="code">Subject code <span>*</span></label>
                <input id="code" name="code" type="text" maxlength="32" value="{{ old('code', $subject->code) }}" placeholder="e.g. BCA-DBMS" required autocomplete="off">
                <small class="field-help">Use a unique code such as BCA-DBMS or FYBCA-CN.</small>
                @error('code')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="form-field">
                <label for="name">Subject name <span>*</span></label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $subject->name) }}" placeholder="e.g. Database Management Systems" required>
                @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="form-field">
                <label for="department">Department / programme <span>*</span></label>
                <input id="department" name="department" type="text" maxlength="100" value="{{ old('department', $subject->department ?: 'BCA') }}" placeholder="e.g. BCA" required>
                @error('department')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="form-field">
                <label for="semester">Semester <span>*</span></label>
                <select id="semester" name="semester" required>
                    @for($semester = 1; $semester <= 12; $semester++)
                        <option value="{{ $semester }}" @selected((string) old('semester', $subject->semester ?: 1) === (string) $semester)>Semester {{ $semester }}</option>
                    @endfor
                </select>
                @error('semester')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="form-field">
                <label for="required_attendance_percent">Required attendance (%) <span>*</span></label>
                <input id="required_attendance_percent" name="required_attendance_percent" type="number" min="1" max="100" step="1" value="{{ old('required_attendance_percent', $subject->required_attendance_percent ?: 75) }}" required>
                <small class="field-help">Set the threshold used by recovery planning and reports.</small>
                @error('required_attendance_percent')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            @if($isEditing && $isAdmin)
                <div class="form-field">
                    <label for="is_active">Catalogue status <span>*</span></label>
                    <select id="is_active" name="is_active" required>
                        <option value="1" @selected((string) old('is_active', (int) $subject->is_active) === '1')>Active</option>
                        <option value="0" @selected((string) old('is_active', (int) $subject->is_active) === '0')>Inactive</option>
                    </select>
                    @error('is_active')<small class="field-error">{{ $message }}</small>@enderror
                </div>
            @endif
        </div>
        @if(!$isEditing)
            <div class="subject-info-note"><span>✦</span><p>This subject will be created as <strong>Active</strong>. It will not automatically enrol students; an Admin can assign it through Student Management. Faculty can edit only the subjects they create, while Admin can manage all subjects.</p></div>
        @endif
        <div class="subject-form-footer"><a class="btn btn-secondary" href="{{ route('subjects.manage.index') }}">Cancel</a><button type="submit" class="btn btn-primary">{{ $isEditing ? 'Save changes' : 'Create subject' }} <span>→</span></button></div>
    </form>
</section>
@endsection
