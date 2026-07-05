<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT HelpDesk — Live Display Board</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body { background: var(--bg); }
        .board-header {
            background: var(--primary);
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .board-header h1 { font-size: 1.5rem; font-weight: 700; margin: 0; }
        .board-clock { font-size: 1.25rem; font-weight: 600; }
        .board-body { padding: 1.5rem 2rem; }
        .board-banner {
            padding: 1rem 1.5rem;
            border-radius: var(--radius);
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .board-banner.available  { background: #dcfce7; color: #166534; border: 2px solid #16a34a; }
        .board-banner.limited    { background: #fef9c3; color: #854d0e; border: 2px solid #ca8a04; }
        .board-banner.all-busy   { background: #fee2e2; color: #991b1b; border: 2px solid #dc2626; }
        .board-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .board-section-title { font-size: 1rem; font-weight: 700; color: var(--primary); margin-bottom: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .staff-item { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; background: var(--surface); border-radius: var(--radius); margin-bottom: 0.5rem; border: 1px solid var(--border); }
        .staff-item .staff-name { font-weight: 600; font-size: 14px; }
        .staff-item .staff-task { font-size: 11px; color: var(--text-muted); margin-top: 2px; }
        .serving-item { padding: 0.875rem 1rem; background: var(--surface); border-radius: var(--radius); margin-bottom: 0.5rem; border: 2px solid var(--primary); }
        .serving-ticket { font-size: 1rem; font-weight: 700; color: var(--primary); font-family: monospace; }
        .serving-info { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
        .queue-count-box { text-align: center; padding: 1rem; background: var(--surface); border-radius: var(--radius); border: 1px solid var(--border); }
        .queue-count-num { font-size: 3rem; font-weight: 800; color: var(--primary); }
        .queue-count-label { font-size: 13px; color: var(--text-muted); }
        .refresh-note { text-align: center; font-size: 11px; color: var(--text-muted); margin-top: 1rem; }
    </style>
</head>
<body>

{{-- Header --}}
<div class="board-header">
    <div style="display:flex;align-items:center;gap:1rem">
        @auth
        <a href="{{ route('staff.dashboard') }}"
            style="color:#fff;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);
                    padding:0.4rem 0.85rem;border-radius:var(--radius);font-size:13px;
                    font-weight:600;text-decoration:none;display:flex;align-items:center;gap:0.4rem">
            ← Back
        </a>
        @endauth
        <h1>🖥️ IT HelpDesk — Live Queue Board</h1>
    </div>
    <div class="board-clock" id="clock">--:-- --</div>
</div>

{{-- Banner --}}
@php
    if ($availCount === 0) {
        $bannerClass = 'all-busy';
        $bannerMsg   = '⛔ All IT Staff are Currently Busy — Please Wait';
    } elseif ($availCount < $totalActive) {
        $bannerClass = 'limited';
        $bannerMsg   = "⚠️ {$availCount} of {$totalActive} IT Staff Available";
    } else {
        $bannerClass = 'available';
        $bannerMsg   = "✅ All {$totalActive} IT Staff are Available";
    }
@endphp

<div class="board-body">
    <div class="board-banner {{ $bannerClass }}">{{ $bannerMsg }}</div>

    <div class="board-grid">

        {{-- Left: Staff Status --}}
        <div>
            <div class="board-section-title">IT Staff Status</div>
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
                $statusLabels = [
                    'available'             => 'Available',
                    'on_job'                => 'On Job',
                    'in_meeting'            => 'In Meeting',
                    'under_time'            => 'Under Time',
                    'on_special_request'    => 'On Special Request',
                    'under_maintenance'     => 'Under Maintenance',
                    'day_off'               => 'Day Off',
                    'on_leave'              => 'On Leave',
                    'done_for_day'          => 'Done for Day',
                ];
            @endphp
            @forelse($staffList as $staff)
            @php $st = $staff->staffStatus?->status ?? 'day_off'; @endphp
            <div class="staff-item">
                <div>
                    <div class="staff-name">{{ $staff->full_name }}</div>
                    @if($st === 'on_job' && $staff->staffStatus?->currentTask)
                        <div class="staff-task">
                            Working on: {{ $staff->staffStatus->currentTask->requestType->name ?? 'Task' }}
                            — {{ $staff->staffStatus->currentTask->department->name ?? '' }}
                        </div>
                    @endif
                </div>
                <span class="badge {{ $statusColors[$st] ?? '' }}">
                    {{ $statusLabels[$st] ?? ucfirst($st) }}
                </span>
            </div>
            @empty
            <div class="empty-state">No IT staff found.</div>
            @endforelse
        </div>

        {{-- Right: Now Serving + Queue Count --}}
        <div>
            <div class="board-section-title">Now Serving</div>
            @forelse($nowServing as $r)
            <div class="serving-item">
                <div class="serving-ticket">{{ $r->ticket_number }}</div>
                <div class="serving-info">
                    {{ $r->requestType->name }} — {{ $r->department->name }}
                    <br>Handled by: {{ $r->assignedTo->full_name ?? '—' }}
                </div>
            </div>
            @empty
            <div style="color:var(--text-muted);font-size:13px;padding:1rem 0">
                No requests currently being served.
            </div>
            @endforelse

            <div style="margin-top:1.5rem">
                <div class="board-section-title">Waiting in Queue</div>
                <div class="queue-count-box">
                    <div class="queue-count-num">{{ $queueCount }}</div>
                    <div class="queue-count-label">Requests waiting to be served</div>
                </div>
            </div>
        </div>

    </div>

    <div class="refresh-note">
        Auto-refreshes every 5 seconds &nbsp;|&nbsp;
        <span id="refreshCount">5</span>s until next refresh
    </div>
</div>

<script>
// Clock
function updateClock() {
    const now = new Date();
    let h = now.getHours();
    const m = String(now.getMinutes()).padStart(2,'0');
    const s = String(now.getSeconds()).padStart(2,'0');
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    document.getElementById('clock').textContent = `${h}:${m}:${s} ${ampm}`;
}
setInterval(updateClock, 1000);
updateClock();

// Countdown + Refresh
let c = 5;
setInterval(function() {
    c--;
    const el = document.getElementById('refreshCount');
    if (el) el.textContent = c;
    if (c <= 0) location.reload();
}, 1000);
</script>
</body>
</html>