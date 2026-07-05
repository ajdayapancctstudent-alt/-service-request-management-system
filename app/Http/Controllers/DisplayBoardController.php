<?php
namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Models\User;

class DisplayBoardController extends Controller
{
    public function index()
    {
        $staffList = User::with(['staffStatus.currentTask.requestType', 'staffStatus.currentTask.department'])
            ->whereIn('role', ['it_staff', 'it_head'])
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $nowServing = ServiceRequest::with(['requestType', 'department', 'assignedTo'])
            ->where('status', 'in_process')
            ->orderBy('accepted_at')
            ->get();

        $queueCount  = ServiceRequest::where('status', 'pending')->count();
        $availCount  = $staffList->filter(fn($s) => $s->staffStatus?->status === 'available')->count();
        $totalActive = $staffList->filter(fn($s) => !in_array($s->staffStatus?->status, ['day_off', 'on_leave']))->count();

        return view('display.board', compact('staffList', 'nowServing', 'queueCount', 'availCount', 'totalActive'));
    }
}
