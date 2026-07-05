@extends('layouts.app')

@section('title', 'Task History')

@include('it-staff.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">Task History</div>
    <div class="page-subtitle">Your completed, escalated and cancelled tasks.</div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">Task History</span></div>
    <div class="card-body-sm">
        <div style="width:100%;overflow-x:auto">
            <table style="width:100%;border-collapse:collapse;table-layout:auto">
                <thead>
                    <tr>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Ticket #</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Type</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Requestor</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Dept</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Urgency</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Status</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Date Requested</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Time Requested</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Time Accepted</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Est. Completion</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Time Completed</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Remarks</th>
                        <th style="white-space:nowrap;padding:0.5rem 0.75rem">Cancel Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $r)
                    <tr>
                        <td class="mono" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ $r->ticket_number }}</td>
                        <td style="padding:0.5rem 0.75rem">{{ $r->requestType->name }}</td>
                        <td class="text-sm">
                            {{ $r->requestor_name ?? $r->walk_in_name ?? '—' }}
                            @if(!$r->requestor && ($r->walk_in_name))
                                <br><span class="badge" style="background:#fef3c7;color:#92400e;font-size:9px">Walk-in</span>
                            @endif
                        </td>
                        <td class="text-sm" style="padding:0.5rem 0.75rem">{{ $r->department->name }}</td>
                        <td style="padding:0.5rem 0.75rem;white-space:nowrap"><span class="badge badge-{{ $r->urgency }}">{{ ucfirst($r->urgency) }}</span></td>
                        <td style="padding:0.5rem 0.75rem;white-space:nowrap"><span class="badge badge-{{ str_replace('_','',$r->status) }}">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span></td>
                        <td class="text-sm text-muted" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ \Carbon\Carbon::parse($r->requested_date)->format('M d, Y') }}</td>
                        <td class="text-sm text-muted" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ \Carbon\Carbon::parse($r->requested_time)->format('h:i A') }}</td>
                        <td class="text-sm text-muted" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ $r->accepted_at ? $r->accepted_at->format('M d, Y h:i A') : '—' }}</td>
                        <td class="text-sm" style="padding:0.5rem 0.75rem;white-space:nowrap">
                            @if($r->estimated_completion)
                                <span style="color:#2563eb;font-weight:500">{{ $r->estimated_completion->format('M d, Y h:i A') }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-sm text-muted" style="padding:0.5rem 0.75rem;white-space:nowrap">{{ $r->completed_at ? $r->completed_at->format('M d, Y h:i A') : '—' }}</td>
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
                    <tr><td colspan="13" class="empty-state">No tasks found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection