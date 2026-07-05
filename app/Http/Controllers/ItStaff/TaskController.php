<?php
namespace App\Http\Controllers\ItStaff;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\ItStaffStatus;
use App\Models\StatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function queue()
    {
        $uid = Auth::id();

        $myTasks = ServiceRequest::with(['requestType', 'requestor', 'department'])
            ->where('assigned_to', $uid)
            ->whereIn('status', ['pending', 'in_process'])
            ->orderByRaw("FIELD(urgency,'urgent','high','medium','low')")
            ->orderByDesc('is_carried_over')
            ->get();

        $unassigned = ServiceRequest::with(['requestType', 'requestor', 'department'])
            ->whereNull('assigned_to')
            ->where('status', 'pending')
            ->orderByDesc('is_carried_over')
            ->orderByRaw("FIELD(urgency,'urgent','high','medium','low')")
            ->orderBy('requested_date')
            ->orderBy('requested_time')
            ->get();

        return view('it-staff.queue', compact('myTasks', 'unassigned'));
    }

    public function accept(Request $request, $id)
    {
        $request->validate([
            'estimated_completion' => 'required|date', // removed after:now — causes timezone mismatch
        ]);

        $user = Auth::user();
        $req  = ServiceRequest::where('id', $id)->where('status', 'pending')->firstOrFail();

        $req->update([
            'assigned_to'          => $user->id,
            'status'               => 'in_process',
            'accepted_at'          => now(),
            'estimated_completion' => Carbon::createFromFormat(
                                          'Y-m-d\TH:i',
                                          $request->estimated_completion,
                                          'Asia/Manila'
                                      )->setTimezone('Asia/Manila'),
        ]);

        ItStaffStatus::updateOrCreate(
            ['user_id' => $user->id],
            ['status'  => 'on_job', 'current_task_id' => $req->id]
        );

        StatusLog::create([
            'user_id'    => $user->id,
            'old_status' => 'available',
            'new_status' => 'on_job',
        ]);

        return back()->with('success', 'Task accepted.');
    }

    public function complete($id)
    {
        $user = Auth::user();
        $req  = ServiceRequest::where('id', $id)->where('assigned_to', $user->id)->firstOrFail();

        $req->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);

        ItStaffStatus::updateOrCreate(
            ['user_id' => $user->id],
            ['status'  => 'available', 'current_task_id' => null]
        );

        StatusLog::create([
            'user_id'    => $user->id,
            'old_status' => 'on_job',
            'new_status' => 'available',
        ]);

        return back()->with('success', 'Task completed.');
    }

    public function escalate(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'required|string|min:3',
        ]);

        $user = Auth::user();
        $req  = ServiceRequest::where('id', $id)->where('assigned_to', $user->id)->firstOrFail();

        $req->update([
            'status'  => 'escalated',
            'remarks' => $request->remarks,
        ]);

        ItStaffStatus::updateOrCreate(
            ['user_id' => $user->id],
            ['status'  => 'available', 'current_task_id' => null]
        );

        StatusLog::create([
            'user_id'    => $user->id,
            'old_status' => 'on_job',
            'new_status' => 'available',
        ]);

        return back()->with('success', 'Task escalated.');
    }

    public function remarks(Request $request, $id)
    {
        $request->validate(['remarks' => 'required|string']);

        ServiceRequest::where('id', $id)
            ->where('assigned_to', Auth::id())
            ->firstOrFail()
            ->update(['remarks' => $request->remarks]);

        return back()->with('success', 'Remarks saved.');
    }

    public function history()
    {
        $tasks = ServiceRequest::with(['requestType', 'requestor', 'department', 'manualNotedBy'])
            ->where('assigned_to', Auth::id())
            ->whereIn('status', ['completed', 'escalated', 'cancelled'])
            ->orderByDesc('updated_at')
            ->get();

        return view('it-staff.history', compact('tasks'));
    }
}