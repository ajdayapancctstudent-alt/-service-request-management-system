<?php
namespace App\Http\Controllers\ItStaff;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\Department;
use App\Models\RequestType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ManualRequestController extends Controller
{
    public function index()
    {
        $departments  = Department::orderBy('name')->get();
        $requestTypes = RequestType::orderBy('name')->get();
        $requestors   = User::where('role', 'requestor')
                            ->where('is_active', true)
                            ->orderBy('full_name')
                            ->get();

        $manualRequests = ServiceRequest::with([
                'requestor', 'department', 'requestType', 'manualNotedBy'
            ])
            ->where('is_manual', true)
            ->orderByDesc('created_at')
            ->get();

        return view('it-staff.manual-request', compact(
            'departments', 'requestTypes', 'requestors', 'manualRequests'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'requestor_id'    => 'nullable|exists:users,id',
            'department_id'   => 'required|exists:departments,id',
            'request_type_id' => 'required|exists:request_types,id',
            'description'     => 'required|string|min:5',
            'urgency'         => 'required|in:low,medium,high,urgent',
            'requested_date'  => 'required|date',
            'requested_time'  => 'required',
        ]);

        $date   = Carbon::parse($request->requested_date, 'Asia/Manila');
        $exists = ServiceRequest::where('queue_date', $date->toDateString())->count();

        $today    = now()->toDateString();
        $count    = ServiceRequest::where('queue_date', $today)->count();
        $queueNum = $count + 1;
        $ticket   = 'ITQ-' . $today . '-' . str_pad($queueNum, 3, '0', STR_PAD_LEFT);

        ServiceRequest::create([
            'ticket_number'      => $ticket,
            'requestor_id'       => $request->requestor_id ?: null,
            'walk_in_name'       => $request->requestor_id ? null : $request->walk_in_name,
            'department_id'      => $request->department_id,
            'request_type_id'    => $request->request_type_id,
            'description'        => $request->description,
            'urgency'            => $request->urgency,
            'status'             => 'pending',
            'requested_date'     => $date->toDateString(),
            'requested_time'     => $request->requested_time,
            'queue_date'         => $date->toDateString(),
            'daily_queue_number' => $exists + 1,
            'is_manual'          => true,
            'manual_noted_by'    => Auth::id(),
        ]);

        return back()->with('success', 'Manual request logged successfully.');
    }
}