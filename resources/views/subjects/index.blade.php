@extends('layouts.app')
@section('title', 'Subjects')
@section('section', 'Subject management')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">ACADEMIC WORKSPACE <span class="eyebrow-line"></span></div>
        <h1>Subject <span>catalog.</span></h1>
        <p class="page-subtitle">Manage subjects, attendance targets, and the academic catalogue used by classes and recovery plans.</p>
    </div>
    <div class="heading-actions"><a class="btn btn-primary" href="{{ route('subjects.manage.create') }}"><span>＋</span> Add subject</a></div>
</div>

@if(session('success'))<div class="cp-flash cp-flash-success" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="cp-flash cp-flash-error" role="alert"><strong>Please review the issue.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

<section class="panel subject-catalog-panel">
    <div class="panel-heading subject-toolbar">
        <div><h2>Subjects</h2><p>{{ $subjects->total() }} catalogue records · deactivation preserves historical data</p></div>
        <form class="search-form" action="{{ route('subjects.manage.index') }}" method="get">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search code, name, department…" aria-label="Search subjects">
            <select name="status" aria-label="Filter by status">
                <option value="all" @selected($status === 'all')>All statuses</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="inactive" @selected($status === 'inactive')>Inactive</option>
            </select>
            <button class="btn btn-secondary" type="submit">Filter</button>
        </form>
    </div>
    <div class="table-wrap">
        <table class="data-table subject-table">
            <thead><tr><th>SUBJECT</th><th>CODE</th><th>SEMESTER</th><th>ATTENDANCE TARGET</th><th>ENROLLED</th><th>SESSIONS</th><th>STATUS</th><th>ACTIONS</th></tr></thead>
            <tbody>
            @forelse($subjects as $subject)
                @php($canEdit = auth()->user()->role === 'admin' || (int) $subject->created_by === (int) auth()->id())
                <tr>
                    <td><div class="subject-name-cell"><span class="subject-code-mark">{{ strtoupper(substr($subject->code, 0, 2)) }}</span><span><strong>{{ $subject->name }}</strong><small>{{ $subject->department }} · Added by {{ $subject->createdBy?->name ?? 'System / legacy record' }}</small></span></div></td>
                    <td><span class="subject-code-pill">{{ $subject->code }}</span></td>
                    <td>Semester {{ $subject->semester }}</td>
                    <td><div class="target-cell"><strong>{{ $subject->required_attendance_percent }}%</strong><span class="target-track"><span style="width:{{ $subject->required_attendance_percent }}%"></span></span></div></td>
                    <td>{{ $subject->students_count }}</td>
                    <td>{{ $subject->class_sessions_count }}</td>
                    <td><span class="status-badge {{ $subject->is_active ? 'status-healthy' : 'status-neutral' }}">{{ $subject->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td><div class="subject-actions">
                        @if($canEdit)<a class="btn btn-secondary btn-small" href="{{ route('subjects.manage.edit', $subject) }}">Edit</a>@else<span class="subject-readonly">View only</span>@endif
                        @if(auth()->user()->role === 'admin')
                            <form method="post" action="{{ route('subjects.manage.status', $subject) }}" onsubmit="return confirm('Are you sure you want to {{ $subject->is_active ? 'deactivate' : 'activate' }} this subject? Existing attendance history will be preserved.');">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn {{ $subject->is_active ? 'btn-warning-soft' : 'btn-secondary' }} btn-small">{{ $subject->is_active ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                        @endif
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty-state">No subjects match this filter. Add a subject to begin the catalogue.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $subjects->links() }}</div>
</section>

<div class="prototype-warning"><span>ⓘ</span><p><strong>Subject workflow:</strong> Admins can manage every subject and activate/deactivate catalogue entries. Faculty can add subjects and edit only subjects they created. A new subject is not automatically assigned to students; Admin must manage enrolments before it appears in student attendance planners.</p></div>
@endsection
