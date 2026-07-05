@extends('layouts.app')

@section('title', 'Dashboard')

@section('sidebar-links')
    <a href="{{ route('requestor.dashboard') }}" class="{{ request()->is('requestor/dashboard') ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
        Dashboard
    </a>
    <a href="{{ route('requestor.submit') }}" class="{{ request()->is('requestor/submit') ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Submit Request
    </a>
    <a href="{{ route('requestor.history') }}" class="{{ request()->is('requestor/history') ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Request History
    </a>
    <a href="{{ route('requestor.profile') }}" class="{{ request()->is('requestor/profile') ? 'active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
        Profile
    </a>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <div class="page-title">Dashboard</div>
            <div class="page-subtitle">
                Welcome back, {{ auth()->user()->full_name }}! &nbsp;
                <span style="color:var(--primary);font-weight:600" id="countdown">10</span>s until refresh.
            </div>
        </div>
        <div class="page-actions">
            <a href="{{ route('requestor.submit') }}" class="btn btn-primary">+ New Request</a>
        </div>
    </div>
</div>

{{-- Announcement Banner --}}

@include('requestor.announcement-banner')

{{-- Stats --}}
<div class="stats-grid mb-4" style="grid-template-columns:repeat(4,1fr)">
    <div class="stat-card" style="border-radius:1rem">
        <div class="stat-card-header"><span class="stat-label">Total Requests</span></div>
        <div class="stat-value">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card" style="border-radius:1rem">
        <div class="stat-card-header"><span class="stat-label">Pending</span></div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
    </div>
    <div class="stat-card" style="border-radius:1rem">
        <div class="stat-card-header"><span class="stat-label">In Process</span></div>
        <div class="stat-value">{{ $stats['in_process'] }}</div>
    </div>
    <div class="stat-card" style="border-radius:1rem">
        <div class="stat-card-header"><span class="stat-label">Completed</span></div>
        <div class="stat-value">{{ $stats['completed'] }}</div>
    </div>
</div>

{{-- Queue + Staff side by side --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem">

    {{-- Queue Status --}}
    <div class="card" style="border-radius:1.25rem;overflow:hidden">
        <div class="card-header" style="border-radius:1.25rem 1.25rem 0 0">
            <span class="card-title">My Queue Status</span>
            @if($activeRequest)
                <span class="badge badge-{{ str_replace('_','',$activeRequest->status) }}">
                    {{ ucfirst(str_replace('_',' ',$activeRequest->status)) }}
                </span>
            @endif
        </div>
        <div class="card-body">
            @if(!$activeRequest)
                <div class="empty-state" style="padding:2rem 0">
                    <p style="margin-bottom:1rem">No active request in queue.</p>
                    <a href="{{ route('requestor.submit') }}" class="btn btn-primary btn-sm">Submit a Request</a>
                </div>
            @else
                @php
                    if ($activeRequest->status === 'in_process') {
                        $qLabel    = 'Currently Being Served';
                        $qSublabel = 'IT Staff: ' . ($activeRequest->assignedTo->full_name ?? 'Assigned');
                        $qColor    = '#16a34a';
                    } elseif ($position === 1) {
                        $qLabel    = 'You are Next!';
                        $qSublabel = 'Get ready, you will be served soon.';
                        $qColor    = '#d97706';
                    } else {
                        $qLabel    = "You are #{$position} in line";
                        $qSublabel = 'Please wait for IT staff.';
                        $qColor    = 'var(--primary)';
                    }
                @endphp

                <div style="text-align:center;padding:1.25rem 0">
                    <div style="font-size:1.75rem;font-weight:800;color:{{ $qColor }};font-family:monospace;letter-spacing:-1px;word-break:break-all">
                        {{ $activeRequest->ticket_number }}
                    </div>
                    <div style="font-weight:600;font-size:1rem;margin-top:0.5rem">{{ $qLabel }}</div>
                    <div style="font-size:0.82rem;color:var(--text-muted);margin-top:0.25rem">{{ $qSublabel }}</div>
                </div>

                {{-- Request detail --}}
                <div style="background:var(--surface2);border-radius:0.875rem;padding:0.875rem;margin-bottom:0.75rem">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;margin-bottom:0.75rem">
                        <div>
                            <div class="text-muted text-xs">Request Type</div>
                            <div style="font-size:13px;font-weight:500;margin-top:2px">{{ $activeRequest->requestType->name }}</div>
                        </div>
                        <div>
                            <div class="text-muted text-xs">Urgency</div>
                            <div style="margin-top:4px">
                                <span class="badge badge-{{ $activeRequest->urgency }}">{{ ucfirst($activeRequest->urgency) }}</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="text-muted text-xs">Description</div>
                        <div style="font-size:13px;margin-top:2px">{{ $activeRequest->description }}</div>
                    </div>
                </div>

                {{-- Timestamps --}}
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.5rem;
                            background:var(--surface2);border-radius:0.875rem;padding:0.75rem;
                            text-align:center;margin-bottom:0.75rem">
                    <div>
                        <div class="text-muted text-xs">Requested</div>
                        <div style="font-size:11px;font-weight:500;margin-top:2px">
                            {{ \Carbon\Carbon::parse($activeRequest->requested_date)->format('M d, Y') }}<br>
                            {{ \Carbon\Carbon::parse($activeRequest->requested_time)->format('h:i A') }}
                        </div>
                    </div>
                    <div>
                        <div class="text-muted text-xs">Accepted</div>
                        <div style="font-size:11px;font-weight:500;margin-top:2px">
                            {{ $activeRequest->accepted_at ? $activeRequest->accepted_at->format('M d, Y h:i A') : '—' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-muted text-xs">Est. Time of Completion</div>
                        <div style="font-size:11px;font-weight:500;margin-top:2px">
                            {{ $activeRequest->estimated_completion ? $activeRequest->estimated_completion -> format('M d, Y h:i A') : '—' }}
                        </div>
                    </div>
                </div>

                @if($activeRequest->remarks)
                <div style="background:var(--surface2);border-radius:0.875rem;padding:0.75rem;margin-bottom:0.75rem">
                    <div class="text-muted text-xs">IT Staff Remarks</div>
                    <div style="font-size:13px;margin-top:4px">{{ $activeRequest->remarks }}</div>
                </div>
                @endif

                {{-- Cancel button — only when pending (not yet accepted) --}}
                @if($activeRequest->status === 'pending')
                <button type="button" class="btn btn-outline btn-sm"
                    onclick="openCancelModal(
                        {{ $activeRequest->id }},
                        '{{ $activeRequest->ticket_number }}',
                        '{{ addslashes($activeRequest->requestType->name) }}',
                        '{{ ucfirst($activeRequest->urgency) }}',
                        '{{ \Carbon\Carbon::parse($activeRequest->requested_date)->format('M d, Y') }} {{ \Carbon\Carbon::parse($activeRequest->requested_time)->format('h:i A') }}'
                    )">
                    Cancel Request
                </button>
                @endif

            @endif
        </div>
    </div>

    {{-- IT Staff Availability --}}
    <div class="card" style="border-radius:1.25rem;overflow:hidden">
        <div class="card-header" style="border-radius:1.25rem 1.25rem 0 0">
            <span class="card-title">IT Staff Availability</span>
            <span class="text-muted text-sm">{{ $availableCount }}/{{ $totalStaff }} available</span>
        </div>
        <div class="card-body-sm">
            @php
                if ($availableCount === 0) {
                    $bannerClass = 'all-busy';
                    $bannerText  = 'All Staff Currently Busy';
                } elseif ($availableCount < $totalStaff) {
                    $bannerClass = 'limited';
                    $bannerText  = "{$availableCount} of {$totalStaff} Staff Available";
                } else {
                    $bannerClass = 'available';
                    $bannerText  = "All {$totalStaff} Staff Available";
                }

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
                $statusLabels = [
                    'available'             => 'Available',
                    'on_job'                => 'On Job',
                    'in_meeting'            => 'In Meeting/Seminar',
                    'under_time'            => 'Under Time',
                    'on_special_request'    => 'On Special Request',
                    'under_maintenance'     => 'Under Maintenance',
                    'day_off'               => 'Day Off',
                    'on_leave'              => 'On Leave',
                    'done_for_day'          => 'Done for the Day',


                ];
            @endphp

            <div class="display-banner {{ $bannerClass }}"
                style="margin-bottom:0.875rem;padding:0.75rem 1rem;border-radius:0.875rem">
                <span style="font-weight:600;font-size:13px">{{ $bannerText }}</span>
            </div>

            @forelse($staffList as $staff)
            @php $st = $staff->staffStatus?->status ?? 'day_off'; @endphp
            <div style="display:flex;justify-content:space-between;align-items:center;
                        padding:0.625rem 0.875rem;margin-bottom:0.4rem;
                        background:var(--surface);border:1px solid var(--border);
                        border-radius:0.75rem">
                <div>
                    <div style="font-weight:600;font-size:13px">{{ $staff->full_name }}</div>
                    @if($st === 'on_job' && $staff->staffStatus?->currentTask)
                        <div class="text-xs text-muted" style="margin-top:2px">
                            Working on: {{ $staff->staffStatus->currentTask->requestType->name ?? 'Task' }}
                        </div>
                    @endif
                </div>
                <span class="badge {{ $statusColors[$st] ?? 'badge-secondary' }}">
                    {{ $statusLabels[$st] ?? ucfirst($st) }}
                </span>
            </div>
            @empty
            <div class="empty-state">No IT staff found.</div>
            @endforelse
        </div>
    </div>

</div>

{{-- Recent Requests --}}
<div class="card" style="border-radius:1.25rem;overflow:hidden">
    <div class="card-header" style="border-radius:1.25rem 1.25rem 0 0">
        <span class="card-title">Recent Requests</span>
        <a href="{{ route('requestor.history') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="card-body-sm">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Type</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Date Requested</th>
                        <th>Time Requested</th>
                        <th>Time Accepted</th>
                        <th>Estimate Time</th>
                        <th>Time Completed</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent as $r)
                    <tr class="{{ $r->is_carried_over ? 'carry-row' : '' }}">
                        <td class="mono">
                            {{ $r->ticket_number }}
                            @if($r->is_carried_over)
                                <br><span class="badge badge-carry">Carry Over</span>
                            @endif
                        </td>
                        <td>{{ $r->requestType->name }}</td>
                        <td><span class="badge badge-{{ $r->urgency }}">{{ ucfirst($r->urgency) }}</span></td>
                        <td><span class="badge badge-{{ str_replace('_','',$r->status) }}">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span></td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_date)->format('M d, Y') }}</td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_time)->format('h:i A') }}</td>
                        <td class="text-sm text-muted">{{ $r->accepted_at ? $r->accepted_at->format('M d, Y h:i A') : '—' }}</td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->estimated_completion)->format('h:i A') }}</td>
                        <td class="text-sm text-muted">{{ $r->completed_at ? $r->completed_at->format('M d, Y h:i A') : '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            No requests yet. <a href="{{ route('requestor.submit') }}">Submit one!</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Cancel Request Modal --}}
<div class="modal-overlay" id="cancelModal">
    <div class="modal" style="max-width:480px">
        <div class="modal-header">
            <span class="modal-title">Cancel Request</span>
            <button class="modal-close" onclick="closeModal('cancelModal')">&times;</button>
        </div>

        {{-- Request summary --}}
        <div style="padding:1rem 1.5rem;border-bottom:1px solid var(--border)">
            <div style="font-size:0.72rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem">
                Request Details
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.5rem">
                <div>
                    <div class="text-muted text-xs">Ticket #</div>
                    <div style="font-weight:700;font-family:monospace;font-size:13px;margin-top:2px" id="cancelTicket"></div>
                </div>
                <div>
                    <div class="text-muted text-xs">Request Type</div>
                    <div style="font-size:13px;font-weight:500;margin-top:2px" id="cancelType"></div>
                </div>
                <div>
                    <div class="text-muted text-xs">Urgency</div>
                    <div style="font-size:13px;margin-top:2px" id="cancelUrgency"></div>
                </div>
                <div>
                    <div class="text-muted text-xs">Date & Time Requested</div>
                    <div style="font-size:13px;margin-top:2px" id="cancelDate"></div>
                </div>
            </div>
        </div>

        <form method="POST" id="cancelForm">
            @csrf
            @method('PATCH')
            <div style="padding:1rem 1.5rem">
                <div class="form-group">
                    <label class="form-label">
                        Reason for Cancellation <span style="color:#ef4444">*</span>
                    </label>

                    {{-- Quick reason chips --}}
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.5rem;margin-bottom:0.75rem">
                        <label id="chip-1"
                            style="display:flex;align-items:center;gap:0.5rem;padding:0.5rem 0.75rem;
                                border:1px solid var(--border);border-radius:0.5rem;cursor:pointer;font-size:13px"
                            onclick="selectReason('chip-1', 'Issue resolved on my own')">
                            ✅ Issue resolved on my own
                        </label>
                        <label id="chip-2"
                            style="display:flex;align-items:center;gap:0.5rem;padding:0.5rem 0.75rem;
                                border:1px solid var(--border);border-radius:0.5rem;cursor:pointer;font-size:13px"
                            onclick="selectReason('chip-2', 'Submitted by mistake')">
                            ❌ Submitted by mistake
                        </label>
                        <label id="chip-3"
                            style="display:flex;align-items:center;gap:0.5rem;padding:0.5rem 0.75rem;
                                border:1px solid var(--border);border-radius:0.5rem;cursor:pointer;font-size:13px"
                            onclick="selectReason('chip-3', 'No longer needed')">
                            🚫 No longer needed
                        </label>
                        <label id="chip-4"
                            style="display:flex;align-items:center;gap:0.5rem;padding:0.5rem 0.75rem;
                                border:1px solid var(--border);border-radius:0.5rem;cursor:pointer;font-size:13px"
                            onclick="selectReason('chip-4', 'Wrong request type')">
                            🔄 Wrong request type
                        </label>
                    </div>

                    <textarea name="cancel_reason" id="cancelReasonText" class="form-control" rows="3"
                        placeholder="Describe your reason or select one above..."
                        required style="resize:none"></textarea>
                    <div style="font-size:11px;color:var(--text-muted);margin-top:0.25rem">
                        Select a quick reason above or type your own.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('cancelModal')">Keep Request</button>
                <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Countdown refresh
let c = 10;
const el = document.getElementById('countdown');
setInterval(function() {
    c--;
    if (c <= 0) location.reload();
    if (el) el.textContent = c;
}, 1000);

// Open cancel modal with request details
function openCancelModal(id, ticket, type, urgency, date) {
    document.getElementById('cancelTicket').textContent  = ticket;
    document.getElementById('cancelType').textContent    = type;
    document.getElementById('cancelUrgency').textContent = urgency;
    document.getElementById('cancelDate').textContent    = date;
    document.getElementById('cancelForm').action         = '/requestor/request/' + id + '/cancel';
    document.getElementById('cancelReasonText').value    = '';

    // Reset all chips
    ['chip-1','chip-2','chip-3','chip-4'].forEach(function(chipId) {
        const chip = document.getElementById(chipId);
        chip.style.borderColor = 'var(--border)';
        chip.style.background  = '';
        chip.style.color       = '';
        chip.style.fontWeight  = '';
    });

    openModal('cancelModal');
}

// Highlight selected chip and fill textarea
function selectReason(chipId, text) {
    ['chip-1','chip-2','chip-3','chip-4'].forEach(function(id) {
        const chip = document.getElementById(id);
        chip.style.borderColor = 'var(--border)';
        chip.style.background  = '';
        chip.style.color       = '';
        chip.style.fontWeight  = '';
    });
    const selected = document.getElementById(chipId);
    selected.style.borderColor = 'var(--primary)';
    selected.style.background  = 'var(--primary-light, #eff6ff)';
    selected.style.color       = 'var(--primary)';
    selected.style.fontWeight  = '600';
    document.getElementById('cancelReasonText').value = text;
}
</script>
@endpush