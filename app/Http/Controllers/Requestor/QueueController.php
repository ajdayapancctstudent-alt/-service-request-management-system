<?php
namespace App\Http\Controllers\Requestor;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Auth;

class QueueController extends Controller
{
    public function index()
    {
        $uid = Auth::id();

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

        return view('requestor.queue', compact('activeRequest', 'position'));
    }
}