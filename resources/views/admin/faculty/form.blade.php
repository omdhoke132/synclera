@extends('layouts.app')
@section('title', $isEditing ? 'Edit faculty' : 'Add faculty')
@section('section', $isEditing ? 'Edit faculty' : 'Add faculty')
@section('content')
<div class="page-heading faculty-page-heading">
    <div>
        <div class="eyebrow">SYNCLERA ADMIN WORKSPACE <span class="eyebrow-line"></span></div>
        <h1>{{ $isEditing ? 'Update faculty' : 'Add faculty' }} <span>member.</span></h1>
        <p class="page-subtitle">{{ $isEditing ? 'Update profile details or set a new temporary password.' : 'Create a secure login for a faculty member.' }}</p>
    </div>
    <div class="heading-actions"><a class="btn btn-secondary" href="{{ route('admin.faculty.index') }}">← Back to faculty</a></div>
</div>

@if($errors->any())<div class="cp-flash cp-flash-error" role="alert"><strong>Please review the issue.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

<section class="panel faculty-form-panel">
    <div class="faculty-form-intro"><span class="faculty-form-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 20v-1.8a4.2 4.2 0 0 0-4.2-4.2H7.7a4.2 4.2 0 0 0-4.2 4.2V20M9.8 10.8a3.8 3.8 0 1 0 0-7.6 3.8 3.8 0 0 0 0 7.6ZM17 8h5M19.5 5.5v5"/></svg></span><div><h2>Faculty profile</h2><p>All fields marked <b>*</b> are required. Passwords must be at least 12 characters.</p></div></div>
    <form class="faculty-admin-form" method="post" action="{{ $isEditing ? route('admin.faculty.update', $faculty) : route('admin.faculty.store') }}">
        @csrf
        @if($isEditing) @method('PUT') @endif
        <div class="faculty-form-grid">
            <div class="faculty-field faculty-field-full"><label for="name">Full name <span>*</span></label><input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $faculty->name) }}" autocomplete="name" placeholder="e.g. Aanya Sharma" required>@error('name')<small class="faculty-field-error">{{ $message }}</small>@enderror</div>
            <div class="faculty-field faculty-field-full"><label for="email">College email address <span>*</span></label><input id="email" name="email" type="email" maxlength="255" value="{{ old('email', $faculty->email) }}" autocomplete="email" placeholder="faculty@college.edu" required>@error('email')<small class="faculty-field-error">{{ $message }}</small>@enderror<p class="faculty-field-help">Each faculty member must have a unique email address for login.</p></div>
            <div class="faculty-field"><label for="password">{{ $isEditing ? 'New password' : 'Temporary password' }} @if(!$isEditing)<span>*</span>@endif</label><input id="password" name="password" type="password" minlength="12" autocomplete="{{ $isEditing ? 'new-password' : 'new-password' }}" {{ $isEditing ? '' : 'required' }} placeholder="At least 12 characters">@error('password')<small class="faculty-field-error">{{ $message }}</small>@enderror<p class="faculty-field-help">{{ $isEditing ? 'Leave blank to keep the current password.' : 'Share privately and ask the user to change it.' }}</p></div>
            <div class="faculty-field"><label for="password_confirmation">Confirm password @if(!$isEditing)<span>*</span>@endif</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" {{ $isEditing ? '' : 'required' }} placeholder="Repeat password"></div>
        </div>
        <div class="faculty-security-note"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 19 6v5.5c0 4.6-2.9 7.7-7 9.5-4.1-1.8-7-4.9-7-9.5V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg><p><strong>Secure by default</strong><br>Passwords are hashed before storage. This form never displays an existing password.</p></div>
        <div class="faculty-form-footer"><a class="btn btn-secondary" href="{{ route('admin.faculty.index') }}">Cancel</a><button class="btn btn-primary" type="submit">{{ $isEditing ? 'Save faculty details' : 'Create faculty account' }} <span>→</span></button></div>
    </form>
</section>
@endsection
