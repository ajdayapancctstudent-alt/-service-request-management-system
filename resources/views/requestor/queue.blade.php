@extends('layouts.app')

@section('title', 'Queue Tracker')

@include('requestor.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">Queue Tracker</div>
    <div class="page-subtitle">
        Real-time queue position.
        <span style="color:var(--primary);font-weight:600" id="countdown">5</span>s until refresh.
    </div>
</div>

@if(!$activeRequest)
    <div class="card" style="border-radius:1.25rem">
        <div class="card-body empty-state">
            <p>No active request in queue.</p>
            <a href="{{ route('requestor.submit') }}" class="btn btn-primary" style="margin-top:1rem">Submit a Request</a>
        </div>
    </div>
@else

{{-- Queue Status Card --}}
@php
    $cardClass = 'queue-status-card';
    $label     = '';
    $sublabel  = '';
    if ($activeRequest->status === 'in_process') {
        $cardClass .= ' serving pulse';
        $label     = 'Currently Being Served';
        $sublabel  = 'IT Staff: ' . ($activeRequest->assignedTo->full_name ?? 'Assigned');
    } elseif ($position === 1) {
        $cardClass .= ' next';
        $label     = 'You are Next!';
        $sublabel  = 'Get ready, you will be served soon.';
    } else {
        $label    = "You are #{$position} in line";
        $sublabel = 'Please wait, IT staff will get to you soon.';
    }
@endphp

<div class="{{ $cardClass }}" style="margin:0 0 1.5rem 0;border-radius:1.5rem">
    <div class="queue-number">{{ $activeRequest->ticket_number }}</div>
    <div class="queue-label">{{ $label }}</div>
    <div class="queue-sublabel">{{ $sublabel }}</div>
</div>

{{-- Request Detail --}}
<div class="card" style="border-radius:1.25rem;overflow:hidden;margin-bottom:1.5rem">
    <div class="card-header" style="border-radius:1.25rem 1.25rem 0 0">
        <span class="card-title mono">{{ $activeRequest->ticket_number }}</span>
        <span class="badge badge-{{ str_replace('_','',$activeRequest->status) }}">
            {{ ucfirst(str_replace('_',' ',$activeRequest->status)) }}
        </span>
    </div>
    <div class="card-body">

        <div class="form-row form-row-2 mb-3">
            <div>
                <div class="text-muted text-sm">Request Type</div>
                <div style="font-weight:500;margin-top:2px">{{ $activeRequest->requestType->name }}</div>
            </div>
            <div>
                <div class="text-muted text-sm">Urgency</div>
                <div style="margin-top:4px">
                    <span class="badge badge-{{ $activeRequest->urgency }}">
                        {{ ucfirst($activeRequest->urgency) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <div class="text-muted text-sm">Description</div>
            <div style="margin-top:2px">{{ $activeRequest->description }}</div>
        </div>

        {{-- Timestamps --}}
        <div class="form-row form-row-3 mb-3"
            style="background:var(--surface2);border-radius:1rem;padding:0.875rem">
            <div>
                <div class="text-muted text-xs">Date Requested</div>
                <div style="font-size:12px;font-weight:500;margin-top:2px">
                    {{ \Carbon\Carbon::parse($activeRequest->requested_date)->format('M d, Y') }}
                </div>
                <div style="font-size:12px;color:var(--text-muted)">
                    {{ \Carbon\Carbon::parse($activeRequest->requested_time)->format('h:i A') }}
                </div>
            </div>
            <div>
                <div class="text-muted text-xs">Time Accepted</div>
                <div style="font-size:12px;font-weight:500;margin-top:2px">
                    {{ $activeRequest->accepted_at
                        ? $activeRequest->accepted_at->format('M d, Y h:i A')
                        : 'Not yet accepted' }}
                </div>
            </div>
            <div>
                <div class="text-muted text-xs">Estimated Time Completion</div>
                <div style="font-size:12px;font-weight:500;margin-top:2px">
                    {{ $activeRequest->estimated_completion
                        ? ($activeRequest->estimated_completion)->format('M d, Y h:i A')
                        : '-' }}
                </div>
            </div>
        </div>

        @if($activeRequest->remarks)
        <div style="background:var(--surface2);border-radius:1rem;padding:0.875rem;margin-bottom:0.75rem">
            <div class="text-muted text-sm">IT Staff Remarks</div>
            <div style="margin-top:4px">{{ $activeRequest->remarks }}</div>
        </div>
        @endif

        @if($activeRequest->status === 'pending')
        <hr class="divider">
        <form method="POST" action="{{ route('requestor.cancel', $activeRequest->id) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-outline"
                onclick="return confirm('Cancel this request?')">
                Cancel Request
            </button>
        </form>
        @endif

    </div>
</div>
@endif

{{-- IT Staff Availability --}}
<div class="card" style="border-radius:1.25rem;overflow:hidden">
    <div class="card-header" style="border-radius:1.25rem 1.25rem 0 0">
        <span class="card-title">IT Staff Availability</span>
        <span class="text-muted text-sm">Live status</span>
    </div>
    <div class="card-body-sm">
        @php
            $staffList = \App\Models\User::with(['staffStatus.currentTask.requestType'])
                ->whereIn('role', ['it_staff', 'it_head'])
                ->where('is_active', true)
                ->orderBy('full_name')
                ->get();

            $availableCount = $staffList->filter(fn($s) => $s->staffStatus?->status === 'available')->count();
            $totalCount     = $staffList->count();
        @endphp

        {{-- Banner --}}
        @php
            if ($availableCount === 0) {
                $bannerClass = 'all-busy';
                $bannerText  = 'All Staff Currently Busy';
            } elseif ($availableCount < $totalCount) {
                $bannerClass = 'limited';
                $bannerText  = "{$availableCount} of {$totalCount} Staff Available";
            } else {
                $bannerClass = 'available';
                $bannerText  = "All {$totalCount} Staff Available";
            }
        @endphp

        <div class="display-banner {{ $bannerClass }}"
            style="margin-bottom:1rem;padding:0.875rem 1rem;border-radius:0.875rem">
            <span style="font-weight:600;font-size:14px">{{ $bannerText }}</span>
        </div>

        {{-- Staff List --}}
        @forelse($staffList as $staff)
        @php
            $status = $staff->staffStatus?->status ?? 'day_off';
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
                'done_for_day'          => 'Done for Day',
            ];
        @endphp
        <div style="margin-bottom:0.5rem;border-radius:0.875rem;padding:0.75rem 1rem;
                    display:flex;justify-content:space-between;align-items:center;
                    background:var(--surface);border:1px solid var(--border)">
            <div>
                <div style="font-weight:600;font-size:13px">{{ $staff->full_name }}</div>
                @if($status === 'on_job' && $staff->staffStatus?->currentTask)
                    <div class="text-xs text-muted" style="margin-top:2px">
                        Working on: {{ $staff->staffStatus->currentTask->requestType->name ?? 'Task' }}
                    </div>
                @endif
            </div>
            <span class="badge {{ $statusColors[$status] ?? 'badge-secondary' }}">
                {{ $statusLabels[$status] ?? ucfirst($status) }}
            </span>
        </div>
        @empty
        <div class="empty-state">No IT staff found.</div>
        @endforelse

    </div>
</div>

@endsection

@push('scripts')
<script>
let c = 5;
const el = document.getElementById('countdown');
setInterval(function() {
    c--;
    if (c <= 0) location.reload();
    if (el) el.textContent = c;
}, 1000);
</script>
@endpush