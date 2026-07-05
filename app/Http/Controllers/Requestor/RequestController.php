<?php
namespace App\Http\Controllers\Requestor;

use App\Http\Controllers\Controller;
use App\Models\RequestType;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        $active = ServiceRequest::where('requestor_id', $user->id)
            ->whereIn('status', ['pending', 'in_process'])
            ->first();

        $types = RequestType::where('is_active', true)->orderBy('name')->get();

        return view('requestor.submit', compact('active', 'types'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $active = ServiceRequest::where('requestor_id', $user->id)
            ->whereIn('status', ['pending', 'in_process'])
            ->first();

        if ($active) {
            return back()->with('error', 'You already have an active request.');
        }

        $request->validate([
            'requester_name'  => 'required|string|min:3',
            'request_type_id' => 'required|exists:request_types,id',
            'urgency'         => 'required|in:low,medium,high,urgent',
            'description'     => 'required|string|min:5',
        ]);

        $today    = now()->toDateString();
        $count    = ServiceRequest::where('queue_date', $today)->count();
        $queueNum = $count + 1;
        $ticket   = 'ITQ-' . $today . '-' . str_pad($queueNum, 3, '0', STR_PAD_LEFT);

        ServiceRequest::create([
            'ticket_number'      => $ticket,
            'requestor_id'       => $user->id,
            'requestor_name'     => $request->requester_name,
            'department_id'      => $user->department_id,
            'request_type_id'    => $request->request_type_id,
            'description'        => $request->description,
            'urgency'            => $request->urgency,
            'status'             => 'pending',
            'daily_queue_number' => $queueNum,
            'queue_date'         => $today,
            'requested_date'     => $today,
            'requested_time'     => now()->toTimeString(),
        ]);

        return back()->with('success', "Request submitted! Ticket: {$ticket}. You are #{$queueNum} in queue.");
    }
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'cancel_reason' => 'required|string|min:3',
        ]);

        $req = ServiceRequest::where('id', $id)
            ->where('requestor_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrFail();

        $req->update([
            'status'           => 'cancelled',
            'cancelled_reason' => $request->cancel_reason,
        ]);

        return redirect()->route('requestor.dashboard')->with('success', 'Request cancelled successfully.');
    }

    public function history()
    {
        $requests = ServiceRequest::with(['requestType', 'assignedTo', 'department'])
            ->where('requestor_id', Auth::id())
            ->orderByDesc('requested_date')
            ->orderByDesc('requested_time')
            ->get();

        return view('requestor.history', compact('requests'));
    }
}