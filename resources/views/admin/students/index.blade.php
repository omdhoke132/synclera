@extends('layouts.app')
@section('title', 'Manage students')
@section('section', 'Manage students')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">ADMIN WORKSPACE <span class="eyebrow-line"></span></div>
        <h1>Manage <span>students.</span></h1>
        <p class="page-subtitle">Create student login accounts, maintain enrolments, and deactivate profiles without deleting attendance history.</p>
    </div>
    <div class="heading-actions">
        <a class="btn btn-primary" href="{{ route('admin.students.create') }}"><span>＋</span> Add student</a>
    </div>
</div>

@if(session('success'))
    <div class="cp-flash cp-flash-success" role="status">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="cp-flash cp-flash-error" role="alert"><strong>Please review the issue.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<section class="panel managed-students-panel">
    <div class="panel-heading managed-students-toolbar">
        <div><h2>Student records</h2><p>{{ $students->total() }} records · includes active and inactive profiles</p></div>
        <form class="search-form student-filter-form" action="{{ route('admin.students.index') }}" method="get">
            <input type="search" name="q" value="{{ $search }}" placeholder="Name, email, or student ID…" aria-label="Search student records">
            <select name="status"><option value="all" @selected($status==='all')>All profiles</option><option value="active" @selected($status==='active')>Active</option><option value="inactive" @selected($status==='inactive')>Inactive</option></select>
            <select name="semester"><option value="all" @selected($semesterFilter==='all')>All semesters</option>@for($semester=1;$semester<=12;$semester++)<option value="{{ $semester }}" @selected($semesterFilter===(string)$semester)>Semester {{ $semester }}</option>@endfor</select>
            <select name="section"><option value="all" @selected($sectionFilter==='all')>All sections</option>@foreach($sections as $section)<option value="{{ $section }}" @selected($sectionFilter===$section)>{{ $section }}</option>@endforeach</select>
            <button type="submit" class="btn btn-secondary">Apply filters</button>
            @if($search!==''||$status!=='all'||$semesterFilter!=='all'||$sectionFilter!=='all')<a class="btn btn-secondary" href="{{ route('admin.students.index') }}">Reset</a>@endif
        </form>
    </div>
    <div class="table-wrap">
        <table class="data-table managed-students-table">
            <thead><tr><th>STUDENT</th><th>STUDENT ID</th><th>SEMESTER</th><th>SUBJECTS</th><th>PROFILE</th><th>ACTIONS</th></tr></thead>
            <tbody>
            @forelse($students as $student)
                <tr>
                    <td><div class="person-cell"><span class="person-avatar avatar-{{ $loop->index % 4 }}">{{ $student->user ? collect(explode(' ', $student->user->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') : 'ST' }}</span><span><a class="student-profile-link" href="{{ route('admin.students.show',$student) }}"><strong>{{ $student->user?->name ?? 'Unlinked account' }}</strong></a><small>{{ $student->user?->email ?? 'No login account' }}</small></span></div></td>
                    <td class="muted-cell">{{ $student->student_code }}</td>
                    <td>Sem {{ $student->semester }} · {{ $student->section }}<small class="table-subline">{{ $student->department }}</small></td>
                    <td><span class="enrolment-count">{{ $student->subjects->count() }} assigned</span><small class="table-subline">{{ $student->attendance_records_count }} attendance records</small></td>
                    <td><span class="status-badge {{ $student->status === 'active' ? 'status-healthy' : 'status-neutral' }}">{{ ucfirst($student->status) }}</span></td>
                    <td><div class="student-row-actions"><a class="btn btn-secondary btn-small" href="{{ route('admin.students.edit', $student) }}">Edit</a><form method="post" action="{{ route('admin.students.status', $student) }}" onsubmit="return confirm('Change this student profile status? Attendance history will be preserved.');">@csrf @method('PATCH')<button type="submit" class="btn {{ $student->status === 'active' ? 'btn-warning-soft' : 'btn-secondary' }} btn-small">{{ $student->status === 'active' ? 'Deactivate' : 'Reactivate' }}</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-state">No student records match these filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $students->links() }}</div>
</section>
<div class="prototype-warning"><span>ⓘ</span><p><strong>Account safety:</strong> Student passwords are stored as hashes. Set a strong temporary password and share it privately. Inactive profiles are retained so historic attendance remains available.</p></div>
@endsection
