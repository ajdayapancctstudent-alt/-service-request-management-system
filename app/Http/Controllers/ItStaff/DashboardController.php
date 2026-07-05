<?php
namespace App\Http\Controllers\ItStaff;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\StatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user   = Auth::user()->load('staffStatus');
        $status = $user->staffStatus->status ?? 'available';

        $stats = [
            'active'          => ServiceRequest::where('assigned_to', $user->id)->where('status', 'in_process')->count(),
            'queue'           => ServiceRequest::whereNull('assigned_to')->where('status', 'pending')->count(),
            'urgent'          => ServiceRequest::whereIn('status', ['pending','in_process'])->where('urgency', 'urgent')->count(),
            'completed_today' => ServiceRequest::where('assigned_to', $user->id)->where('status', 'completed')->whereDate('completed_at', today())->count(),
        ];

        $myTasks = ServiceRequest::with(['requestType', 'requestor', 'department'])
            ->where('assigned_to', $user->id)
            ->whereNotIn('status', ['completed', 'cancelled'])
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

        return view('it-staff.dashboard', compact('status', 'stats', 'myTasks', 'unassigned'));
    }
}    