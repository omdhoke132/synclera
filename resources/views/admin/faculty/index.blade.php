@extends('layouts.app')
@section('title', 'Faculty management')
@section('section', 'Faculty management')
@section('content')
<div class="page-heading faculty-page-heading">
    <div>
        <div class="eyebrow">SYNCLERA ADMIN WORKSPACE <span class="eyebrow-line"></span></div>
        <h1>Faculty <span>management.</span></h1>
        <p class="page-subtitle">Create faculty access, keep profiles current, and preserve teaching history when accounts change.</p>
    </div>
    <div class="heading-actions"><a class="btn btn-primary" href="{{ route('admin.faculty.create') }}"><span>＋</span> Add faculty</a></div>
</div>

@if(session('success'))<div class="cp-flash cp-flash-success" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="cp-flash cp-flash-error" role="alert"><strong>Please review the issue.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

<section class="faculty-metrics-grid" aria-label="Faculty account summary">
    <article class="faculty-metric-card"><span class="faculty-metric-icon faculty-metric-blue"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 20v-1.8a4.2 4.2 0 0 0-4.2-4.2H7.7a4.2 4.2 0 0 0-4.2 4.2V20M9.8 10.8a3.8 3.8 0 1 0 0-7.6 3.8 3.8 0 0 0 0 7.6ZM16 3.5a3.8 3.8 0 0 1 0 7.3M17 14h.3a4.2 4.2 0 0 1 4.2 4.2V20"/></svg></span><span class="faculty-metric-label">Total faculty</span><strong>{{ number_format($totalCount) }}</strong><small>All faculty accounts</small></article>
    <article class="faculty-metric-card"><span class="faculty-metric-icon faculty-metric-green"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg></span><span class="faculty-metric-label">Active accounts</span><strong>{{ number_format($activeCount) }}</strong><small>Can sign in to Synclera</small></article>
    <article class="faculty-metric-card"><span class="faculty-metric-icon faculty-metric-amber"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v10M12 17v.1M5.2 21h13.6c1.5 0 2.4-1.6 1.6-2.9L13.6 5c-.7-1.3-2.5-1.3-3.2 0L3.6 18.1C2.8 19.4 3.7 21 5.2 21Z"/></svg></span><span class="faculty-metric-label">Inactive accounts</span><strong>{{ number_format($inactiveCount) }}</strong><small>Login access disabled</small></article>
</section>

<section class="panel faculty-table-panel">
    <div class="panel-heading faculty-toolbar">
        <div><h2>Faculty directory</h2><p>{{ $faculties->total() }} matching account{{ $faculties->total() === 1 ? '' : 's' }} · teaching sessions remain linked to each faculty ID</p></div>
        <form class="faculty-search-form" action="{{ route('admin.faculty.index') }}" method="get">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search name or email…" aria-label="Search faculty">
            <select name="status" aria-label="Filter faculty status"><option value="all" @selected($status === 'all')>All status</option><option value="active" @selected($status === 'active')>Active</option><option value="inactive" @selected($status === 'inactive')>Inactive</option></select>
            <button class="btn btn-secondary btn-small" type="submit">Filter</button>
        </form>
    </div>
    <div class="table-wrap">
        <table class="data-table faculty-table">
            <thead><tr><th>FACULTY MEMBER</th><th>ACCOUNT STATUS</th><th>CLASS SESSIONS</th><th>JOINED</th><th>ACTIONS</th></tr></thead>
            <tbody>
            @forelse($faculties as $faculty)
                <tr>
                    <td><div class="faculty-person-cell"><span class="faculty-avatar faculty-avatar-{{ $loop->index % 5 }}">{{ collect(explode(' ', $faculty->name))->filter()->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}</span><span><strong>{{ $faculty->name }}</strong><small>{{ $faculty->email }}</small></span></div></td>
                    <td><span class="faculty-status {{ $faculty->is_active ? 'faculty-status-active' : 'faculty-status-inactive' }}"><i></i>{{ $faculty->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td><span class="faculty-session-count">{{ number_format((int) ($faculty->sessions_count ?? 0)) }}</span><small class="faculty-subline">Scheduled sessions</small></td>
                    <td class="faculty-date-cell">{{ $faculty->created_at?->format('d M Y') ?? '—' }}</td>
                    <td><div class="faculty-row-actions"><a class="btn btn-secondary btn-small" href="{{ route('admin.faculty.edit', $faculty) }}">Edit profile</a><form method="post" action="{{ route('admin.faculty.status', $faculty) }}" onsubmit="return confirm('Are you sure you want to {{ $faculty->is_active ? 'deactivate' : 'reactivate' }} this faculty account? Historical class sessions and attendance records will be preserved.');">@csrf @method('PATCH')<button class="btn {{ $faculty->is_active ? 'btn-warning-soft' : 'btn-secondary' }} btn-small" type="submit">{{ $faculty->is_active ? 'Deactivate' : 'Reactivate' }}</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty-state">No faculty accounts match these filters. Add a faculty member to get started.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $faculties->links() }}</div>
</section>

<div class="faculty-tip"><span class="faculty-tip-icon">✦</span><p><strong>Teaching assignments</strong><br>Assign faculty to a subject when creating a class session. Deactivating an account blocks new logins while preserving existing session and attendance history.</p></div>
@endsection
