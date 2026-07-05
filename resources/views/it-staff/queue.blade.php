@extends('layouts.app')

@section('title', 'Task Queue')

@include('it-staff.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">Task Queue</div>
    <div class="page-subtitle">View and manage your assigned tasks.</div>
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
                        <th>Type</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Date Requested</th>
                        <th>Time Requested</th>
                        <th>Time Accepted</th>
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
                        <td>
                            {{ $r->requestor->full_name }}
                            <br><span class="text-xs text-muted">{{ $r->department->name }}</span>
                        </td>
                        <td>{{ $r->requestType->name }}</td>
                        <td><span class="badge badge-{{ $r->urgency }}">{{ ucfirst($r->urgency) }}</span></td>
                        <td><span class="badge badge-{{ str_replace('_','',$r->status) }}">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span></td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_date)->format('M d, Y') }}</td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_time)->format('h:i A') }}</td>
                        <td class="text-sm text-muted">{{ $r->accepted_at ? $r->accepted_at->format('M d, Y h:i A') : '—' }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline btn-sm"
                                    onclick="openRemarks({{ $r->id }}, '{{ $r->ticket_number }}')">
                                    Remarks
                                </button>
                                {{-- Complete button triggers confirm modal --}}
                                <button type="button" class="btn btn-success btn-sm"
                                    onclick="openConfirm('complete', {{ $r->id }}, '{{ $r->ticket_number }}')">
                                    Complete
                                </button>
                                {{-- Escalate button triggers confirm modal --}}
                                <button type="button" class="btn btn-warning btn-sm"
                                    onclick="openConfirm('escalate', {{ $r->id }}, '{{ $r->ticket_number }}')">
                                    Escalate
                                </button>
                            </div>
                            {{-- Hidden forms submitted programmatically --}}
                            <form method="POST" id="form-complete-{{ $r->id }}" action="{{ route('staff.complete', $r->id) }}" style="display:none">
                                @csrf
                            </form>
                            <form method="POST" id="form-escalate-{{ $r->id }}" action="{{ route('staff.escalate', $r->id) }}" style="display:none">
                                @csrf
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="empty-state">No active assigned tasks.</td></tr>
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
                        <td>
                            {{ $r->requestor->full_name }}
                            <br><span class="text-xs text-muted">{{ $r->department->name }}</span>
                        </td>
                        <td>{{ $r->requestType->name }}</td>
                        <td><span class="badge badge-{{ $r->urgency }}">{{ ucfirst($r->urgency) }}</span></td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_date)->format('M d, Y') }}</td>
                        <td class="text-sm text-muted">{{ \Carbon\Carbon::parse($r->requested_time)->format('h:i A') }}</td>
                        <td>
                            <form method="POST" action="{{ route('staff.accept', $r->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">Accept</button>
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

{{-- Remarks Modal --}}
<div class="modal-overlay" id="remarksModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Add Remarks — <span id="remarksTicket"></span></span>
            <button class="modal-close" onclick="closeModal('remarksModal')">&times;</button>
        </div>
        <form method="POST" id="remarksForm">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label class="form-label">Remarks / Notes</label>
                <textarea name="remarks" class="form-control" rows="4"
                    placeholder="Enter your notes or what you found/did..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('remarksModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Remarks</button>
            </div>
        </form>
    </div>
</div>

{{-- Confirm Action Modal --}}
<div class="modal-overlay" id="confirmModal">
    <div class="modal" style="max-width: 420px;">
        <div class="modal-header">
            <span class="modal-title" id="confirmTitle">Confirm Action</span>
            <button class="modal-close" onclick="closeModal('confirmModal')">&times;</button>
        </div>
        <div class="modal-body" style="padding: 1.25rem 1.5rem;">
            <div style="display: flex; align-items: flex-start; gap: 0.875rem;">
                <div id="confirmIcon" style="flex-shrink: 0; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;"></div>
                <div>
                    <p id="confirmMessage" style="margin: 0 0 0.25rem; font-weight: 500; font-size: 0.95rem;"></p>
                    <p id="confirmTicketLabel" style="margin: 0; font-size: 0.82rem; color: var(--text-muted, #6b7280);"></p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('confirmModal')">Cancel</button>
            <button type="button" class="btn" id="confirmBtn" onclick="submitConfirmed()">Confirm</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ── Remarks modal ────────────────────────────────────────────────
function openRemarks(id, ticket) {
    document.getElementById('remarksTicket').textContent = ticket;
    document.getElementById('remarksForm').action = '/it-staff/tasks/' + id + '/remarks';
    openModal('remarksModal');
}

// ── Confirm modal ────────────────────────────────────────────────
let _confirmFormId = null;

const confirmConfig = {
    complete: {
        title:   'Mark as Completed',
        message: 'Are you sure you want to mark this task as completed?',
        btnClass: 'btn-success',
        iconBg:  '#dcfce7',
        iconColor: '#16a34a',
        icon:    '✓',
    },
    escalate: {
        title:   'Escalate Request',
        message: 'Are you sure you want to escalate this request?',
        btnClass: 'btn-warning',
        iconBg:  '#fef9c3',
        iconColor: '#b45309',
        icon:    '⚠',
    },
};

function openConfirm(action, id, ticket) {
    const cfg = confirmConfig[action];
    _confirmFormId = 'form-' + action + '-' + id;

    document.getElementById('confirmTitle').textContent      = cfg.title;
    document.getElementById('confirmMessage').textContent    = cfg.message;
    document.getElementById('confirmTicketLabel').textContent = 'Ticket: ' + ticket;

    const icon = document.getElementById('confirmIcon');
    icon.style.background = cfg.iconBg;
    icon.style.color      = cfg.iconColor;
    icon.textContent      = cfg.icon;

    const btn = document.getElementById('confirmBtn');
    btn.className = 'btn ' + cfg.btnClass;
    btn.textContent = cfg.title;

    openModal('confirmModal');
}

function submitConfirmed() {
    if (_confirmFormId) {
        document.getElementById(_confirmFormId).submit();
    }
}
</script>
@endpush