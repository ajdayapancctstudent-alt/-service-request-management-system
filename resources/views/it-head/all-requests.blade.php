@extends('layouts.app')

@section('title', 'All Requests')

@extends('it-head.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">All Requests</div>
    <div class="page-subtitle">View and manage all service requests in the system.</div>
</div>

{{-- Filter Bar --}}
<div class="card mb-4">
    <div class="card-header">
        <span class="card-title">🔍 Filter Requests</span>
        <a href="{{ route('staff.reports') }}" class="btn btn-outline btn-sm">Clear</a>
    </div>
    <div class="card-body" style="padding:0.875rem 1.25rem">
        <form method="GET" action="{{ route('staff.reports') }}">
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:0.625rem;margin-bottom:0.625rem">
                <div>
                    <label class="form-label" style="font-size:11px;margin-bottom:3px">Date From</label>
                    <input type="date" name="date_from" class="form-control" style="font-size:12px;padding:0.35rem 0.6rem" value="{{ request('date_from') }}">
                </div>
                <div>
                    <label class="form-label" style="font-size:11px;margin-bottom:3px">Date To</label>
                    <input type="date" name="date_to" class="form-control" style="font-size:12px;padding:0.35rem 0.6rem" value="{{ request('date_to') }}">
                </div>
                <div>
                    <label class="form-label" style="font-size:11px;margin-bottom:3px">Month</label>
                    <select name="month" class="form-control" style="font-size:12px;padding:0.35rem 0.6rem">
                        <option value="">All Months</option>
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:0.625rem;margin-bottom:0.625rem">
                <div>
                    <label class="form-label" style="font-size:11px;margin-bottom:3px">Year</label>
                    <select name="year" class="form-control" style="font-size:12px;padding:0.35rem 0.6rem">
                        <option value="">All Years</option>
                        @foreach(range(now()->year, now()->year - 5) as $y)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" style="font-size:11px;margin-bottom:3px">Status</label>
                    <select name="status" class="form-control" style="font-size:12px;padding:0.35rem 0.6rem">
                        <option value="">All Statuses</option>
                        <option value="pending"    {{ request('status') === 'pending'    ? 'selected' : '' }}>Pending</option>
                        <option value="in_process" {{ request('status') === 'in_process' ? 'selected' : '' }}>In Process</option>
                        <option value="completed"  {{ request('status') === 'completed'  ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled"  {{ request('status') === 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                        <option value="escalated"  {{ request('status') === 'escalated'  ? 'selected' : '' }}>Escalated</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" style="font-size:11px;margin-bottom:3px">Urgency</label>
                    <select name="urgency" class="form-control" style="font-size:12px;padding:0.35rem 0.6rem">
                        <option value="">All Urgency</option>
                        <option value="low"    {{ request('urgency') === 'low'    ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('urgency') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high"   {{ request('urgency') === 'high'   ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ request('urgency') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr auto;gap:0.625rem;align-items:flex-end">
                <div>
                    <label class="form-label" style="font-size:11px;margin-bottom:3px">IT Staff</label>
                    <select name="staff_id" class="form-control" style="font-size:12px;padding:0.35rem 0.6rem">
                        <option value="">All Staff</option>
                        @foreach($itStaff as $s)
                            <option value="{{ $s->id }}" {{ request('staff_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div></div>
                <button type="submit" class="btn btn-primary btn-sm" style="height:fit-content">Apply Filter</button>
            </div>
        </form>
    </div>
</div>

{{-- Summary Strip --}}
<div class="stats-grid mb-4">
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">Total</span></div>
        <div class="stat-value">{{ $summary['total'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">Completed</span></div>
        <div class="stat-value">{{ $summary['completed'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">Pending / In Process</span></div>
        <div class="stat-value">{{ $summary['pending'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">Cancelled</span></div>
        <div class="stat-value">{{ $summary['cancelled'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">Escalated</span></div>
        <div class="stat-value">{{ $summary['escalated'] }}</div>
    </div>
</div>

{{-- Logbook Table --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">📋 Request Logbook</span>
        <span class="text-muted text-sm">{{ $summary['total'] }} record(s) found</span>
    </div>
    <div class="card-body-sm">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ticket #</th>
                        <th>Requestor</th>
                        <th>Dept</th>
                        <th>Type</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Date Requested</th>
                        <th>Time Requested</th>
                        <th>Time Accepted</th>
                        <th>Time Completed</th>
                        <th>Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $i => $r)
                    <tr class="{{ $r->is_carried_over ? 'carry-row' : '' }}">
                        <td class="text-muted text-sm">{{ $i + 1 }}</td>
                        <td class="mono">
                            {{ $r->ticket_number }}
                            @if($r->is_carried_over)
                                <br><span class="badge badge-carry">Carry Over</span>
                            @endif
                        </td>
                        <td style="padding:0.5rem 0.6rem;font-size:11px;word-break:break-word">
                            @if($r->requestor_name)
                                {{ $r->requestor_name }}
                            @elseif($r->walk_in_name)
                                {{ $r->walk_in_name }}
                                <br><span class="badge" style="background:#fef3c7;color:#92400e;font-size:9px">Walk-in</span>
                            @else
                                <span style="color:var(--text-muted)">Walk-in/From call</span>
                            @endif
                        </td>
                        <td class="text-sm">{{ $r->department->name }}</td>
                        <td class="text-sm">{{ $r->requestType->name }}</td>
                        <td><span class="badge badge-{{ $r->urgency }}">{{ ucfirst($r->urgency) }}</span></td>
                        <td><span class="badge badge-{{ str_replace('_','',$r->status) }}">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span></td>
                        <td class="text-sm">{{ $r->assignedTo->full_name ?? '—' }}</td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_date)->format('M d, Y') }}</td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_time)->format('h:i A') }}</td>
                        <td class="text-sm text-muted">{{ $r->accepted_at ? $r->accepted_at->format('M d, Y h:i A') : '—' }}</td>
                        <td class="text-sm text-muted">{{ $r->completed_at ? $r->completed_at->format('M d, Y h:i A') : '—' }}</td>
                        <td class="text-sm">{{ $r->remarks ?? '—' }}</td>
                        <td>
                            @if(!in_array($r->status, ['completed','cancelled']))
                            <button class="btn btn-outline btn-sm"
                                onclick="openReassign({{ $r->id }}, '{{ $r->ticket_number }}')">
                                Reassign
                            </button>
                            @else
                            <span class="text-muted text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="14" class="empty-state">No records found for the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Reassign Modal --}}
<div class="modal-overlay" id="reassignModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Reassign — <span id="reassignTicket"></span></span>
            <button class="modal-close" onclick="closeModal('reassignModal')">&times;</button>
        </div>
        <form method="POST" id="reassignForm">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">Assign To</label>
                <select name="staff_id" class="form-control" required>
                    <option value="">Select IT Staff</option>
                    @foreach($itStaff as $s)
                        <option value="{{ $s->id }}">{{ $s->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('reassignModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Reassign</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openReassign(id, ticket) {
    document.getElementById('reassignTicket').textContent = ticket;
    document.getElementById('reassignForm').action = '/it-staff/all-requests/' + id + '/reassign';
    openModal('reassignModal');
}
</script>
@endpush