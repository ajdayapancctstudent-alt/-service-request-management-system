@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('sidebar-links')
    <a href="{{ route('staff.dashboard') }}" class="{{ request()->is('it-staff/dashboard') ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
        Dashboard
    </a>
    <a href="{{ route('staff.history') }}" class="{{ request()->is('it-staff/history') ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Task History
    </a>
    <a href="{{ route('staff.manual') }}" class="{{ request()->is('it-staff/manual-request') ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
        Manual Request
    </a>
    <a href="{{ route('staff.announcements') }}" class="{{ request()->is('it-staff/announcements') ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46"/></svg>
        Announcements
    </a>
    @if(auth()->user()->role === 'it_head')
        <a href="{{ route('staff.accounts') }}" class="{{ request()->is('it-staff/accounts') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
            Manage Accounts
        </a>
        <a href="{{ route('staff.all-requests') }}" class="{{ request()->is('it-staff/all-requests') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            All Requests
        </a>
        <a href="{{ route('staff.departments') }}" class="{{ request()->is('it-staff/departments') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
            Departments
        </a>
        <a href="{{ route('staff.request-types') }}" class="{{ request()->is('it-staff/request-types') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Request Types
        </a>
        <a href="{{ route('staff.reports') }}" class="{{ request()->is('it-staff/reports') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
            Reports
        </a>
        <a href="{{ route('display.board') }}" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25A2.25 2.25 0 015.25 3h13.5A2.25 2.25 0 0121 5.25z"/></svg>
            Display Board
        </a>
    @endif
    <a href="{{ route('staff.profile') }}" class="{{ request()->is('it-staff/profile') ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
        Profile
    </a>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <div class="page-title">Dashboard</div>
            <div class="page-subtitle">Welcome, {{ auth()->user()->full_name }}</div>
        </div>
        <div class="page-actions">
            <span class="text-muted text-sm">My Status:</span>
            @php
                $statusColors = [
                    'available'             => 'badge-available',
                    'on_job'                => 'badge-onjob',
                    'in_meeting'            => 'badge-meeting',
                    'under_time'            => 'badge-undertime',
                    'on_special_request'    => 'badge-srqst',
                    'under_maintenance'     => 'badge-maintenance',
                    'day_off'               => 'badge-dayoff',
                    'on_leave'              => 'badge-leave',
                    'done_for_day'          => 'badge-doneforday',
                ];
            @endphp
            <span class="badge {{ $statusColors[$status] ?? 'badge-secondary' }}">
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </span>
            <form method="POST" action="{{ route('staff.status') }}" style="display:inline">
                @csrf
                @method('PATCH')
                <select name="status" class="form-control"
                    style="width:170px;display:inline-block"
                    onchange="this.form.submit()">
                    <option value="available"            {{ $status === 'available'            ? 'selected' : '' }}>Available</option>
                    <option value="on_job"               {{ $status === 'on_job'               ? 'selected' : '' }}>On Job</option>
                    <option value="in_meeting"           {{ $status === 'in_meeting'           ? 'selected' : '' }}>In Meeting</option>
                    <option value="under_time"           {{ $status === 'under_time'           ? 'selected' : '' }}>Under Time</option>
                    <option value="on_special_request"   {{ $status === 'on_special_request'   ? 'selected' : '' }}>On Special Request</option>
                    <option value="under_maintenance"    {{ $status === 'under_maintenance'    ? 'selected' : '' }}>Under Maintenance</option>
                    <option value="day_off"              {{ $status === 'day_off'              ? 'selected' : '' }}>Day Off</option>
                    <option value="on_leave"             {{ $status === 'on_leave'             ? 'selected' : '' }}>On Leave</option>
                    <option value="done_for_day"         {{ $status === 'done_for_day'         ? 'selected' : '' }}>Done for the Day</option>
                </select>
            </form>
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="stats-grid mb-4">
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">My Active Tasks</span></div>
        <div class="stat-value">{{ $stats['active'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">Unassigned Queue</span></div>
        <div class="stat-value">{{ $stats['queue'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">Urgent</span></div>
        <div class="stat-value">{{ $stats['urgent'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">Completed Today</span></div>
        <div class="stat-value">{{ $stats['completed_today'] }}</div>
    </div>
</div>

{{-- IT Staff Availability --}}
@php
    use App\Models\User;
    use App\Models\ItStaffStatus;
    $allStaff = User::whereIn('role', ['it_staff', 'it_head'])->where('is_active', true)->get();
    $staffStatusMap = ItStaffStatus::pluck('status', 'user_id');
    $statusColors2 = [
        'available'             => ['bg' => '#dcfce7', 'color' => '#16a34a', 'label' => 'Available'],
        'on_job'                => ['bg' => '#dbeafe', 'color' => '#1d4ed8', 'label' => 'On Job'],
        'in_meeting'            => ['bg' => '#ede9fe', 'color' => '#7c3aed', 'label' => 'In Meeting/Seminar'],
        'under_time'            => ['bg' => '#f1f5f9', 'color' => '#475569', 'label' => 'Under Time'],
        'on_special_request'    => ['bg' => '#e0f2fe', 'color' => '#0284c7', 'label' => 'On Special Request'],
        'under_maintenance'     => ['bg' => '#ffedd5', 'color' => '#ea580c', 'label' => 'Under Maintenance'],
        'day_off'               => ['bg' => '#f3f4f6', 'color' => '#6b7280', 'label' => 'Day Off'],
        'on_leave'              => ['bg' => '#fef9c3', 'color' => '#b45309', 'label' => 'On Leave'],
        'done_for_day'          => ['bg' => '#fee2e2', 'color' => '#dc2626', 'label' => 'Done for Day'],
    ];
@endphp
<div class="card mb-4">
    <div class="card-header">
        <span class="card-title">IT Staff Availability</span>
        <span class="text-muted text-sm">{{ $allStaff->count() }} staff member(s)</span>
    </div>
    <div class="card-body" style="padding:1rem 1.25rem">
        @if($allStaff->isEmpty())
            <p class="text-muted text-sm">No IT staff found.</p>
        @else
            <div style="display:flex;flex-wrap:wrap;gap:0.75rem">
                @foreach($allStaff as $s)
                    @php
                        $st = $staffStatusMap[$s->id] ?? 'available';
                        $sc = $statusColors2[$st] ?? ['bg' => '#f3f4f6', 'color' => '#6b7280', 'label' => ucfirst($st)];
                        $isMe = $s->id === auth()->id();
                    @endphp
                    <div style="display:flex;align-items:center;gap:0.6rem;
                                background:var(--bg-secondary);border-radius:0.75rem;
                                padding:0.5rem 0.875rem;
                                border:1px solid {{ $isMe ? '#2563eb' : 'var(--border)' }}">
                        <div style="width:34px;height:34px;border-radius:50%;
                                    background:{{ $sc['bg'] }};color:{{ $sc['color'] }};
                                    display:flex;align-items:center;justify-content:center;
                                    font-weight:700;font-size:0.85rem;flex-shrink:0">
                            {{ strtoupper(substr($s->full_name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-size:0.82rem;font-weight:500;line-height:1.2">
                                {{ $s->full_name }}
                                @if($isMe)
                                    <span style="font-size:9px;background:#2563eb;color:#fff;
                                                border-radius:4px;padding:1px 5px;margin-left:4px">You</span>
                                @endif
                            </div>
                            <div style="font-size:11px;color:{{ $sc['color'] }};margin-top:1px">
                                {{ $sc['label'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- My Active Tasks --}}
<div class="card mb-4">
    <div class="card-header"><span class="card-title">My Active Tasks</span></div>
    <div class="card-body-sm">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Requestor</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Date Requested</th>
                        <th>Time Requested</th>
                        <th>Time Accepted</th>
                        <th>Est. Completion</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myTasks as $r)
                    <tr class="{{ $r->is_carried_over ? 'carry-row' : '' }}">
                        <td class="mono">
                            {{ $r->ticket_number }}
                            @if($r->is_carried_over)
                                <br><span class="badge badge-carry">Carry Over</span>
                            @endif
                        </td>
                        <td style="padding:0.5rem 0.6rem;font-size:11px;word-break:break-word">
                            @if($r->requestor_name)
                                {{ $r->requestor_name }}
                                <br><span class="badge" style="background:#ede9fe;color:#7c3aed;font-size:9px">
                                    {{ $r->requestor->department->name ?? 'Dept. Account' }}
                                </span>
                            @elseif($r->requestor)
                                {{ $r->requestor->full_name }}
                            @elseif($r->walk_in_name)
                                {{ $r->walk_in_name }}
                                <br><span class="badge" style="background:#fef3c7;color:#92400e;font-size:9px">Walk-in</span>
                            @else
                                <span style="color:var(--text-muted)">Walk-in/From call</span>
                            @endif
                        </td>
                        <td>{{ $r->department->location ?? '—' }}</td>
                        <td>{{ $r->requestType->name }}</td>
                        <td><span class="badge badge-{{ $r->urgency }}">{{ ucfirst($r->urgency) }}</span></td>
                        <td><span class="badge badge-{{ str_replace('_','',$r->status) }}">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span></td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_date)->format('M d, Y') }}</td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_time)->format('h:i A') }}</td>
                        <td class="text-sm text-muted">{{ $r->accepted_at ? $r->accepted_at->format('M d, Y h:i A') : '—' }}</td>
                        <td class="text-sm text-muted">
                            @if($r->estimated_completion)
                                <span style="color:#2563eb;font-weight:500">
                                    {{ \Carbon\Carbon::parse($r->estimated_completion)->format('M d, Y h:i A') }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-success btn-sm"
                                    onclick="openConfirm('complete', {{ $r->id }}, '{{ $r->ticket_number }}')">
                                    Complete
                                </button>
                                <button type="button" class="btn btn-warning btn-sm"
                                    onclick="openEscalate({{ $r->id }}, '{{ $r->ticket_number }}')">
                                    Escalate
                                </button>
                            </div>
                            <form method="POST" id="form-complete-{{ $r->id }}" action="{{ route('staff.complete', $r->id) }}" style="display:none">
                                @csrf
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="empty-state">No active tasks. Accept a task from the queue below.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Unassigned Queue --}}
<div class="card">
    <div class="card-header"><span class="card-title">Unassigned Queue</span></div>
    <div class="card-body-sm">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Requestor</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Urgency</th>
                        <th>Date Requested</th>
                        <th>Time Requested</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($unassigned as $r)
                    <tr class="{{ $r->is_carried_over ? 'carry-row' : '' }}">
                        <td class="mono">
                            {{ $r->ticket_number }}
                            @if($r->is_carried_over)
                                <br><span class="badge badge-carry">Carry Over</span>
                            @endif
                        </td>
                        <td style="padding:0.5rem 0.6rem;font-size:11px;word-break:break-word">
                            @if($r->requestor_name)
                                {{ $r->requestor_name }}
                                <br><span class="badge" style="background:#ede9fe;color:#7c3aed;font-size:9px">
                                    {{ $r->requestor->department->name ?? 'Dept. Account' }}
                                </span>
                            @elseif($r->requestor)
                                {{ $r->requestor->full_name }}
                            @elseif($r->walk_in_name)
                                {{ $r->walk_in_name }}
                                <br><span class="badge" style="background:#fef3c7;color:#92400e;font-size:9px">Walk-in</span>
                            @else
                                <span style="color:var(--text-muted)">Walk-in/From call</span>
                            @endif
                        </td>
                        <td>{{ $r->department->location ?? '—' }}</td>
                        <td>{{ $r->requestType->name }}</td>
                        <td><span class="badge badge-{{ $r->urgency }}">{{ ucfirst($r->urgency) }}</span></td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_date)->format('M d, Y') }}</td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_time)->format('h:i A') }}</td>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm"
                                onclick="openAccept({{ $r->id }}, '{{ $r->ticket_number }}', '{{ $r->requestType->name }}', '{{ $r->requester_name ?? $r->requestor->full_name ?? $r->walk_in_name ?? 'Walk-in' }}', '{{ addslashes(Str::limit($r->description, 120)) }}')"
                                Accept
                            </button>
                            <form method="POST" id="form-accept-{{ $r->id }}" action="{{ route('staff.accept', $r->id) }}" style="display:none">
                                @csrf
                                <input type="hidden" name="estimated_completion" id="est-{{ $r->id }}">
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="empty-state">No unassigned requests in queue.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Escalate Modal --}}
<div class="modal-overlay" id="escalateModal">
    <div class="modal" style="max-width:460px">
        <div class="modal-header">
            <span class="modal-title">Escalate — <span id="escalateTicket"></span></span>
            <button class="modal-close" onclick="closeModal('escalateModal')">&times;</button>
        </div>
        <form method="POST" id="escalateForm">
            @csrf
            <div style="padding:1.25rem 1.5rem">
                <div style="display:flex;align-items:flex-start;gap:0.875rem;margin-bottom:1rem">
                    <div style="flex-shrink:0;width:40px;height:40px;border-radius:50%;
                                background:#fef9c3;color:#b45309;
                                display:flex;align-items:center;justify-content:center;font-size:1.2rem">⚠</div>
                    <div>
                        <p style="margin:0 0 0.25rem;font-weight:500;font-size:0.95rem">Are you sure you want to escalate this request?</p>
                        <p style="margin:0;font-size:0.82rem;color:var(--text-muted)">This will flag the request for higher-level attention.</p>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Escalation Remarks <span style="color:#ef4444">*</span></label>
                    <textarea name="remarks" class="form-control" rows="4" required
                        placeholder="Describe why you are escalating this request..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('escalateModal')">Cancel</button>
                <button type="submit" class="btn btn-warning">Escalate</button>
            </div>
        </form>
    </div>
</div>

{{-- Accept Modal --}}
<div class="modal-overlay" id="acceptModal">
    <div class="modal" style="max-width:460px">
        <div class="modal-header">
            <span class="modal-title">Accept — <span id="acceptTicket"></span></span>
            <button class="modal-close" onclick="closeModal('acceptModal')">&times;</button>
        </div>
        <div style="padding:1.25rem 1.5rem">
            <div style="background:var(--bg-secondary);border-radius:0.75rem;padding:0.875rem 1rem;margin-bottom:1rem">
                <div class="text-sm text-muted" style="margin-bottom:2px">Request</div>
                <div style="font-weight:500" id="acceptTypeName"></div>
                <div class="text-sm text-muted" id="acceptRequestorName"></div>
                <div style="margin-top:0.5rem;padding-top:0.5rem;border-top:1px solid var(--border)">
                    <div class="text-xs text-muted" style="margin-bottom:2px">Description</div>
                    <div style="font-size:0.82rem;line-height:1.5;color:var(--text)" id="acceptDescription"></div>
                </div>
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Estimated Completion Time <span style="color:#ef4444">*</span></label>
                <input type="datetime-local" id="acceptEstInput" class="form-control" required>
                <div class="text-xs text-muted" style="margin-top:4px">Set when you expect to finish this task.</div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('acceptModal')">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="submitAccept()">Accept Task</button>
        </div>
    </div>
</div>

{{-- Confirm Complete Modal --}}
<div class="modal-overlay" id="confirmModal">
    <div class="modal" style="max-width:420px">
        <div class="modal-header">
            <span class="modal-title" id="confirmTitle">Confirm Action</span>
            <button class="modal-close" onclick="closeModal('confirmModal')">&times;</button>
        </div>
        <div class="modal-body" style="padding:1.25rem 1.5rem">
            <div style="display:flex;align-items:flex-start;gap:0.875rem">
                <div style="flex-shrink:0;width:40px;height:40px;border-radius:50%;
                            background:#dcfce7;color:#16a34a;
                            display:flex;align-items:center;justify-content:center;font-size:1.2rem">✓</div>
                <div>
                    <p style="margin:0 0 0.25rem;font-weight:500;font-size:0.95rem">Are you sure you want to mark this task as completed?</p>
                    <p id="confirmTicketLabel" style="margin:0;font-size:0.82rem;color:var(--text-muted)"></p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('confirmModal')">Cancel</button>
            <button type="button" class="btn btn-success" id="confirmBtn" onclick="submitConfirmed()">Mark Complete</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openEscalate(id, ticket) {
    document.getElementById('escalateTicket').textContent = ticket;
    document.getElementById('escalateForm').action = '/it-staff/tasks/' + id + '/escalate';
    document.querySelector('#escalateForm textarea[name="remarks"]').value = '';
    openModal('escalateModal');
}

let _acceptId = null;
function openAccept(id, ticket, type, requestor, description) {
    _acceptId = id;
    document.getElementById('acceptTicket').textContent        = ticket;
    document.getElementById('acceptTypeName').textContent      = type;
    document.getElementById('acceptRequestorName').textContent = requestor;
    document.getElementById('acceptDescription').textContent   = description || '—';
    
    // Get current Manila time then add 1 hour
    const now = new Date();
    const manilaStr = now.toLocaleString('en-US', { timeZone: 'Asia/Manila' });
    const manila = new Date(manilaStr);
    manila.setHours(manila.getHours() + 1);
    const pad = n => String(n).padStart(2, '0');
    const local = manila.getFullYear() + '-' +
        pad(manila.getMonth() + 1) + '-' +
        pad(manila.getDate()) + 'T' +
        pad(manila.getHours()) + ':' +
        pad(manila.getMinutes());
    document.getElementById('acceptEstInput').value = local;
    openModal('acceptModal');
}

function submitAccept() {
    const val = document.getElementById('acceptEstInput').value;
    if (!val) { alert('Please set an estimated completion time.'); return; }
    document.getElementById('est-' + _acceptId).value = val;
    document.getElementById('form-accept-' + _acceptId).submit();
}

let _confirmFormId = null;
function openConfirm(action, id, ticket) {
    _confirmFormId = 'form-complete-' + id;
    document.getElementById('confirmTicketLabel').textContent = 'Ticket: ' + ticket;
    openModal('confirmModal');
}

function submitConfirmed() {
    if (_confirmFormId) document.getElementById(_confirmFormId).submit();
}
</script>
@endpush