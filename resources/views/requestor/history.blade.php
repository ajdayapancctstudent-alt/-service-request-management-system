@extends('layouts.app')

@section('title', 'Request History')

@include('requestor.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">Request History</div>
    <div class="page-subtitle">All your past and current IT service requests.</div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">All Requests</span></div>
    <div class="card-body-sm">
        <div style="width:100%;overflow-x:auto">
            <table style="width:100%;border-collapse:collapse;table-layout:auto">
                <thead>
                    <tr>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Ticket #</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Requestor</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Type</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Urgency</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Status</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Date Requested</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Time Requested</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Time Accepted</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Est. Completion</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Time Completed</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">IT Staff</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Remarks</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Cancel Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $r)
                    <tr class="{{ $r->is_carried_over ? 'carry-row' : '' }}">
                        <td class="mono" style="padding:0.5rem 0.75rem;white-space:nowrap">
                            {{ $r->ticket_number }}
                            @if($r->is_carried_over)
                                <br><span class="badge badge-carry">Carry Over</span>
                            @endif
                        </td>
                        <td class="text-sm" style="padding:0.5rem 0.75rem">{{ $r->requestor_name }}</td>
                        <td style="padding:0.5rem 0.75rem">{{ $r->requestType->name }}</td>
                        <td style="padding:0.5rem 0.75rem;white-space:nowrap"><span class="badge badge-{{ $r->urgency }}">{{ ucfirst($r->urgency) }}</span></td>
                        <td style="padding:0.5rem 0.75rem;white-space:nowrap"><span class="badge badge-{{ str_replace('_','',$r->status) }}">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span></td>
                        <td class="text-sm text-muted" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ \Carbon\Carbon::parse($r->requested_date)->format('M d, Y') }}</td>
                        <td class="text-sm text-muted" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ \Carbon\Carbon::parse($r->requested_time)->format('h:i A') }}</td>
                        <td class="text-sm text-muted" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ $r->accepted_at ? $r->accepted_at->format('M d, Y h:i A') : '—' }}</td>
                        <td class="text-sm text-muted" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ $r->estimated_completion ? \Carbon\Carbon::parse($r->estimated_completion)->format('h:i A') : '—' }}</td>
                        <td class="text-sm text-muted" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ $r->completed_at ? $r->completed_at->format('M d, Y h:i A') : '—' }}</td>
                        <td class="text-sm" style="padding:0.5rem 0.75rem">{{ $r->assignedTo->full_name ?? '—' }}</td>
                        <td class="text-sm" style="padding:0.5rem 0.75rem;max-width:180px;word-break:break-word">{{ $r->remarks ?? '—' }}</td>
                        <td class="text-sm" style="padding:0.5rem 0.75rem;max-width:180px;word-break:break-word">
                            @if($r->cancelled_reason)
                                <span style="color:#ef4444">{{ $r->cancelled_reason }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="11" class="empty-state">No requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection