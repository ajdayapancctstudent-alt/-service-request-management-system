@extends('layouts.app')

@section('title', 'Manual Request')

@include('it-staff.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">Manual / Walk-in Request</div>
    <div class="page-subtitle">Log a request made via call, walk-in, or personal request on behalf of a requestor.</div>
</div>

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4">
        @foreach($errors->all() as $e)
            <div>{{ $e }}</div>
        @endforeach
    </div>
@endif

{{-- Form --}}
<div class="card mb-4">
    <div class="card-header">
        <span class="card-title">✏️ Log New Manual Request</span>
        <span class="badge" style="background:#f0f9ff;color:#0369a1;border:1px solid #bae6fd;font-size:11px">
            Logged by: {{ auth()->user()->full_name }}
        </span>
    </div>
    <div class="card-body" style="padding:1.25rem">
        <form method="POST" action="{{ route('staff.manual.store') }}">
            @csrf

            {{-- Row 1: Requestor + Walk-in Name --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Requestor <span class="text-muted text-xs">(optional if walk-in)</span></label>
                    <select name="requestor_id" id="requestorSelect" class="form-control"
                        onchange="toggleWalkIn(this.value)">
                        <option value="">-- Walk-in / Unregistered --</option>
                        @foreach($requestors as $r)
                            <option value="{{ $r->id }}" {{ old('requestor_id') == $r->id ? 'selected' : '' }}>
                                {{ $r->requestor_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0" id="walkInField">
                    <label class="form-label">Walk-in Name <span style="color:#ef4444">*</span>
                        <span class="text-muted text-xs">(if unregistered)</span>
                    </label>
                    <input type="text" name="walk_in_name" id="walkInName" class="form-control"
                        placeholder="Enter full name of the requestor..."
                        value="{{ old('walk_in_name') }}">
                </div>
            </div>

            {{-- Row 2: Department + Request Type --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Department <span style="color:#ef4444">*</span></label>
                    <select name="department_id" class="form-control" required>
                        <option value="">-- Select Department --</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}" {{ old('department_id') == $d->id ? 'selected' : '' }}>
                                {{ $d->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Request Type <span style="color:#ef4444">*</span></label>
                    <select name="request_type_id" class="form-control" required>
                        <option value="">-- Select Type --</option>
                        @foreach($requestTypes as $t)
                            <option value="{{ $t->id }}" {{ old('request_type_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Row 3: Urgency + Date + Time --}}
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-bottom:1rem">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Urgency <span style="color:#ef4444">*</span></label>
                    <select name="urgency" class="form-control" required>
                        <option value="">-- Select Urgency --</option>
                        <option value="low"    {{ old('urgency') === 'low'    ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('urgency') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high"   {{ old('urgency') === 'high'   ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ old('urgency') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Date of Request <span style="color:#ef4444">*</span></label>
                    <input type="date" name="requested_date" class="form-control"
                        value="{{ old('requested_date', now()->toDateString()) }}" required>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Time of Request <span style="color:#ef4444">*</span></label>
                    <input type="time" name="requested_time" class="form-control"
                        value="{{ old('requested_time', now()->format('H:i')) }}" required>
                </div>
            </div>

            {{-- Description --}}
            <div class="form-group" style="margin-bottom:1rem">
                <label class="form-label">Description / Problem <span style="color:#ef4444">*</span></label>
                <textarea name="description" class="form-control" rows="4" required
                    placeholder="Describe the issue or request in detail...">{{ old('description') }}</textarea>
            </div>

            <div style="display:flex;justify-content:flex-end">
                <button type="submit" class="btn btn-primary">Log Request</button>
            </div>
        </form>
    </div>
</div>

{{-- Logged Manual Requests --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">📋 Manual Request Log</span>
        <span class="text-muted text-sm">{{ $manualRequests->count() }} record(s)</span>
    </div>
    <div class="card-body-sm">
        <table style="width:100%;border-collapse:collapse;table-layout:fixed">
            <thead>
                <tr>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:4%">#</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:13%">Ticket #</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:13%">Requestor</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:10%">Dept</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:11%">Type</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:7%">Urgency</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:8%">Status</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:10%">Date</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:8%">Time</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:12%">Logged By</th>
                    <th style="padding:0.5rem 0.6rem;font-size:11px;width:4%">Type</th>
                </tr>
            </thead>
            <tbody>
                @forelse($manualRequests as $i => $r)
                <tr>
                    <td style="padding:0.5rem 0.6rem;font-size:11px;color:var(--text-muted)">{{ $i + 1 }}</td>
                    <td class="mono" style="padding:0.5rem 0.6rem;font-size:11px;word-break:break-all">{{ $r->ticket_number }}</td>
                    <td style="padding:0.5rem 0.6rem;font-size:11px;word-break:break-word">
                        @if($r->requestor)
                            {{ $r->requestor->full_name }}
                        @elseif($r->walk_in_name)
                            {{ $r->walk_in_name }}
                            <br><span class="badge" style="background:#fef3c7;color:#92400e;font-size:9px">Walk-in</span>
                        @else
                            <span style="color:var(--text-muted)">Walk-in/From call</span>
                        @endif
                    </td>
                    <td style="padding:0.5rem 0.6rem;font-size:11px;word-break:break-word">{{ $r->department->name }}</td>
                    <td style="padding:0.5rem 0.6rem;font-size:11px;word-break:break-word">{{ $r->requestType->name }}</td>
                    <td style="padding:0.5rem 0.6rem;font-size:11px"><span class="badge badge-{{ $r->urgency }}">{{ ucfirst($r->urgency) }}</span></td>
                    <td style="padding:0.5rem 0.6rem;font-size:11px"><span class="badge badge-{{ str_replace('_','',$r->status) }}">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span></td>
                    <td style="padding:0.5rem 0.6rem;font-size:11px;color:var(--text-muted)">{{ \Carbon\Carbon::parse($r->requested_date)->format('M d, Y') }}</td>
                    <td style="padding:0.5rem 0.6rem;font-size:11px;color:var(--text-muted)">{{ \Carbon\Carbon::parse($r->requested_time)->format('h:i A') }}</td>
                    <td style="padding:0.5rem 0.6rem;font-size:11px;word-break:break-word">{{ $r->manualNotedBy->full_name ?? '—' }}</td>
                    <td style="padding:0.5rem 0.6rem;font-size:11px">
                        @if($r->requestor_id)
                            <span class="badge" style="background:#f0f9ff;color:#0369a1;border:1px solid #bae6fd;font-size:9px">Reg</span>
                        @else
                            <span class="badge" style="background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-size:9px">Walk</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="11" class="empty-state">No manual requests logged yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleWalkIn(val) {
    const field    = document.getElementById('walkInField');
    const nameInput = document.getElementById('walkInName');
    if (val === '') {
        field.style.display = 'block';
    } else {
        field.style.display = 'none';
        nameInput.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    toggleWalkIn(document.getElementById('requestorSelect').value);
});
</script>
@endpush