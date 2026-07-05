<?php
namespace App\Http\Controllers\Requestor;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $uid = Auth::id();

        $stats = [
            'total'      => ServiceRequest::where('requestor_id', $uid)->count(),
            'pending'    => ServiceRequest::where('requestor_id', $uid)->where('status', 'pending')->count(),
            'in_process' => ServiceRequest::where('requestor_id', $uid)->where('status', 'in_process')->count(),
            'completed'  => ServiceRequest::where('requestor_id', $uid)->where('status', 'completed')->count(),
        ];

        $recent = ServiceRequest::with(['requestType', 'assignedTo'])
            ->where('requestor_id', $uid)
            ->orderByDesc('requested_date')
            ->orderByDesc('requested_time')
            ->take(10)
            ->get();

        // Queue data
        $activeRequest = ServiceRequest::with(['requestType', 'assignedTo'])
            ->where('requestor_id', $uid)
            ->whereIn('status', ['pending', 'in_process'])
            ->latest()
            ->first();

        $position = null;
        if ($activeRequest && $activeRequest->status === 'pending') {
            $queue = ServiceRequest::where('status', 'pending')
                ->orderByDesc('is_carried_over')
                ->orderBy('requested_date')
                ->orderBy('requested_time')
                ->pluck('id')
                ->toArray();
            $position = array_search($activeRequest->id, $queue) + 1;
        }

        // Staff availability
        $staffList = User::with(['staffStatus.currentTask.requestType'])
            ->whereIn('role', ['it_staff', 'it_head'])
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $availableCount = $staffList->filter(fn($s) => $s->staffStatus?->status === 'available')->count();
        $totalStaff     = $staffList->count();

        return view('requestor.dashboard', compact(
            'stats', 'recent', 'activeRequest', 'position',
            'staffList', 'availableCount', 'totalStaff'
        ));

       $activeAnnouncements = Announcement::active()->orderByDesc('created_at')->get();

        return view('requestor.dashboard', compact(
            'stats', 'recent', 'activeRequest', 'position',
            'staffList', 'availableCount', 'totalStaff',
            'activeAnnouncements' // must pass this
        ));
            
            }
}