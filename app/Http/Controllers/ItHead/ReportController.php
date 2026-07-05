<?php
namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function allRequests(Request $request)
    {
        $query = ServiceRequest::with(['requestType', 'department', 'requestor', 'assignedTo']);

        // Filters
        if ($request->filled('date_from')) {
            $query->whereDate('requested_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('requested_date', '<=', $request->date_to);
        }
        if ($request->filled('month')) {
            $query->whereMonth('requested_date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('requested_date', $request->year);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('urgency')) {
            $query->where('urgency', $request->urgency);
        }
        if ($request->filled('staff_id')) {
            $query->where('assigned_to', $request->staff_id);
        }

        $requests = $query
            ->orderByDesc('requested_date')
            ->orderByDesc('requested_time')
            ->get();

        $itStaff = User::whereIn('role', ['it_staff', 'it_head'])
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $summary = [
            'total'     => $requests->count(),
            'completed' => $requests->where('status', 'completed')->count(),
            'pending'   => $requests->whereIn('status', ['pending', 'in_process'])->count(),
            'cancelled' => $requests->where('status', 'cancelled')->count(),
            'escalated' => $requests->where('status', 'escalated')->count(),
            'carried'   => $requests->where('is_carried_over', true)->count(),
        ];

        return view('it-head.all-requests', compact(
            'requests', 'itStaff', 'summary'
        ));
    }

    public function reassign(Request $request, $id)
    {
        $request->validate(['staff_id' => 'required|exists:users,id']);

        ServiceRequest::findOrFail($id)->update([
            'assigned_to' => $request->staff_id,
            'status'      => 'in_process',
            'accepted_at' => now(),
        ]);

        return back()->with('success', 'Request reassigned.');
    }

    public function index(Request $request)
    {
        $query = ServiceRequest::with(['requestType', 'department', 'requestor', 'assignedTo']);

        // Filters
        if ($request->filled('date_from')) {
            $query->whereDate('requested_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('requested_date', '<=', $request->date_to);
        }
        if ($request->filled('month')) {
            $query->whereMonth('requested_date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('requested_date', $request->year);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('urgency')) {
            $query->where('urgency', $request->urgency);
        }
        if ($request->filled('staff_id')) {
            $query->where('assigned_to', $request->staff_id);
        }

        $requests = $query
            ->orderByDesc('requested_date')
            ->orderByDesc('requested_time')
            ->get();

        $itStaff = User::whereIn('role', ['it_staff', 'it_head'])
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $summary = [
            'total'     => $requests->count(),
            'completed' => $requests->where('status', 'completed')->count(),
            'pending'   => $requests->whereIn('status', ['pending', 'in_process'])->count(),
            'cancelled' => $requests->where('status', 'cancelled')->count(),
            'escalated' => $requests->where('status', 'escalated')->count(),
            'carried'   => $requests->where('is_carried_over', true)->count(),
        ];

        $byStaff = $requests->whereNotNull('assigned_to')->groupBy('assigned_to');
        $byType  = $requests->groupBy('request_type_id');
        $byDept  = $requests->groupBy('department_id');

        return view('it-head.reports', compact(
            'requests', 'summary', 'byStaff', 'byType', 'byDept', 'itStaff'
        ));
    }
}