@extends('layouts.app')

@section('title', 'Reports')

@include('it-head.sidebar')

@section('content')
<div class="page-header">
    <div class="page-title">Reports & Logbook</div>
    <div class="page-subtitle">Detailed service request report with filters.</div>
</div>

{{-- Filter Bar --}}
{{-- Filter Bar --}}
<div class="card mb-4">
    <div class="card-header">
        <span class="card-title">🔍 Filter Report</span>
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

{{-- Summary Stats --}}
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
    <div class="stat-card">
        <div class="stat-card-header"><span class="stat-label">Carry Overs</span></div>
        <div class="stat-value">{{ $summary['carried'] }}</div>
    </div>
</div>

{{-- Performance by Staff --}}
<div class="card mb-4">
    <div class="card-header"><span class="card-title">👤 Performance by Staff</span></div>
    <div class="card-body-sm">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>IT Staff</th>
                        <th>Total Handled</th>
                        <th>Completed</th>
                        <th>Escalated</th>
                        <th>Completion Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($byStaff as $staffId => $items)
                    @php
                        $total     = $items->count();
                        $completed = $items->where('status','completed')->count();
                        $rate      = $total > 0 ? round(($completed / $total) * 100) : 0;
                    @endphp
                    <tr>
                        <td class="text-muted text-sm">{{ $loop->iteration }}</td>
                        <td style="font-weight:500">{{ $items->first()->assignedTo->full_name ?? 'Unknown' }}</td>
                        <td>{{ $total }}</td>
                        <td>{{ $completed }}</td>
                        <td>{{ $items->where('status','escalated')->count() }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:0.5rem">
                                <div style="flex:1;height:6px;background:var(--border);border-radius:99px;overflow:hidden">
                                    <div style="width:{{ $rate }}%;height:100%;background:#16a34a;border-radius:99px"></div>
                                </div>
                                <span class="text-sm">{{ $rate }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="empty-state">No data for selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- By Type and Dept side by side --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem">
    {{-- By Request Type --}}
    <div class="card">
        <div class="card-header"><span class="card-title">🗂️ By Request Type</span></div>
        <div class="card-body-sm">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Total</th>
                        <th>Done</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($byType as $typeId => $items)
                    <tr>
                        <td class="text-muted text-sm">{{ $loop->iteration }}</td>
                        <td style="font-size:12px">{{ $items->first()->requestType->name ?? '—' }}</td>
                        <td>{{ $items->count() }}</td>
                        <td>{{ $items->where('status','completed')->count() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="empty-state">No data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- By Department --}}
    <div class="card">
        <div class="card-header"><span class="card-title">🏢 By Department</span></div>
        <div class="card-body-sm">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Department</th>
                        <th>Total</th>
                        <th>Done</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($byDept as $deptId => $items)
                    <tr>
                        <td class="text-muted text-sm">{{ $loop->iteration }}</td>
                        <td style="font-size:12px">{{ $items->first()->department->name ?? '—' }}</td>
                        <td>{{ $items->count() }}</td>
                        <td>{{ $items->where('status','completed')->count() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="empty-state">No data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Full Logbook --}}
<div class="card">
    <div class="card-header">
        <div>
            <span class="card-title">📋 Full Request Logbook</span>
            <span class="text-muted text-sm" style="margin-left:0.5rem">{{ $summary['total'] }} record(s) found</span>
        </div>
        <button type="button" onclick="exportPDF()" class="btn btn-outline btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:middle">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Export PDF
        </button>
        <button type="button" onclick="exportExcel()" class="btn btn-outline btn-sm" style="margin-left:0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:middle">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 4v16h16V4H4zm2 2h12v12H6V6zm3 3v6l5-3-5-3z"/>
            </svg>
            Export Excel
        </button>
    </div>
    <div class="card-body-sm">
        <div class="table-wrap">
            <table class="logbook-table">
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
                        <td class="text-sm">
                            {{ $r->requestor_name ?? $r->walk_in_name ?? 'Walk-in/From call' }}
                            @if(!$r->requestor && ($r->walk_in_name))
                                <br><span class="badge" style="background:#fef3c7;color:#92400e;font-size:9px">Walk-in</span>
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
                    </tr>
                    @empty
                    <tr><td colspan="13" class="empty-state">No records found for the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- No terminal commands needed — loaded via CDN --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script>
function exportPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
    const primaryColor = [26, 60, 94];
    const now = new Date().toLocaleString('en-PH', {
        year: 'numeric', month: 'long', day: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });

    // Header
    doc.setFillColor(...primaryColor);
    doc.rect(0, 0, 297, 22, 'F');
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(16);
    doc.setFont('helvetica', 'bold');
    doc.text('IT HelpDesk — Request Logbook Report', 14, 13);
    doc.setFontSize(9);
    doc.setFont('helvetica', 'normal');
    doc.text('Generated: ' + now, 14, 19);

    // Active filters row
    doc.setTextColor(100, 100, 100);
    doc.setFontSize(8);
    const filters = [];
    @if(request('date_from')) filters.push('From: {{ request("date_from") }}'); @endif
    @if(request('date_to'))   filters.push('To: {{ request("date_to") }}');     @endif
    @if(request('month'))     filters.push('Month: {{ \Carbon\Carbon::create()->month(request("month"))->format("F") }}'); @endif
    @if(request('year'))      filters.push('Year: {{ request("year") }}');       @endif
    @if(request('status'))    filters.push('Status: {{ ucfirst(request("status")) }}'); @endif
    @if(request('urgency'))   filters.push('Urgency: {{ ucfirst(request("urgency")) }}'); @endif
    const filterText = filters.length > 0
        ? 'Filters: ' + filters.join('  |  ')
        : 'Filters: None (showing all records)';
    doc.text(filterText, 14, 27);

    // Summary stats table
    doc.setTextColor(0, 0, 0);
    doc.setFontSize(10);
    doc.setFont('helvetica', 'bold');
    doc.text('Summary', 14, 34);
    doc.autoTable({
        startY: 37,
        head: [['Total', 'Completed', 'Pending / In Process', 'Cancelled', 'Escalated', 'Carry Overs']],
        body: [[
            '{{ $summary["total"] }}',
            '{{ $summary["completed"] }}',
            '{{ $summary["pending"] }}',
            '{{ $summary["cancelled"] }}',
            '{{ $summary["escalated"] }}',
            '{{ $summary["carried"] }}'
        ]],
        theme: 'grid',
        headStyles: { fillColor: primaryColor, textColor: 255, fontStyle: 'bold', fontSize: 9 },
        bodyStyles: { fontSize: 10, fontStyle: 'bold', halign: 'center' },
        columnStyles: {
            0: { cellWidth: 22 }, 1: { cellWidth: 22 }, 2: { cellWidth: 40 },
            3: { cellWidth: 22 }, 4: { cellWidth: 22 }, 5: { cellWidth: 25 }
        },
        margin: { left: 14 },
    });

    // Logbook table
    doc.setFontSize(10);
    doc.setFont('helvetica', 'bold');
    doc.text('Full Request Logbook', 14, doc.lastAutoTable.finalY + 8);

    const tableRows = [];
    document.querySelectorAll('.logbook-table tbody tr').forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length < 2) return;
        tableRows.push(Array.from(cells).map(c => c.innerText.trim().replace(/\n/g, ' ')));
    });

    doc.autoTable({
        startY: doc.lastAutoTable.finalY + 11,
        head: [['#', 'Ticket #', 'Requestor', 'Dept', 'Type', 'Urgency', 'Status', 'Assigned To', 'Date', 'Time', 'Accepted', 'Completed', 'Remarks']],
        body: tableRows,
        theme: 'striped',
        headStyles: { fillColor: primaryColor, textColor: 255, fontStyle: 'bold', fontSize: 8 },
        bodyStyles: { fontSize: 7.5, cellPadding: 1.5 },
        alternateRowStyles: { fillColor: [245, 247, 250] },
        columnStyles: {
            0:  { cellWidth: 8,  halign: 'center' },
            1:  { cellWidth: 22, font: 'courier' },
            2:  { cellWidth: 22 },
            3:  { cellWidth: 20 },
            4:  { cellWidth: 22 },
            5:  { cellWidth: 14, halign: 'center' },
            6:  { cellWidth: 18, halign: 'center' },
            7:  { cellWidth: 22 },
            8:  { cellWidth: 20 },
            9:  { cellWidth: 14 },
            10: { cellWidth: 26 },
            11: { cellWidth: 26 },
            12: { cellWidth: 'auto' },
        },
        margin: { left: 14, right: 14 },
        didDrawPage: function(data) {
            const pageCount = doc.internal.getNumberOfPages();
            doc.setFontSize(7);
            doc.setTextColor(150);
            doc.text(
                'Page ' + data.pageNumber + ' of ' + pageCount + '  —  IT HelpDesk Logbook Report',
                14, doc.internal.pageSize.height - 5
            );
        }
    });

    doc.save('it-helpdesk-report-' + new Date().toISOString().slice(0, 10) + '.pdf');
}
function exportExcel() {
    // Select the table
    const table = document.querySelector('.logbook-table');

    // Convert HTML table to worksheet
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.table_to_sheet(table);

    XLSX.utils.book_append_sheet(wb, ws, "Logbook");

    // Save Excel file
    XLSX.writeFile(wb, 'it-helpdesk-report-' + new Date().toISOString().slice(0, 10) + '.xlsx');
}
</script>
@endpush