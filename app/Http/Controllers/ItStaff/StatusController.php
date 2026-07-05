<?php
namespace App\Http\Controllers\ItStaff;

use App\Http\Controllers\Controller;
use App\Models\StatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatusController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'status' => 'required|in:available,on_job,in_meeting,day_off,on_leave,done_for_day,under_time,on_special_request,under_maintenance',
        ]);

        $user      = Auth::user()->load('staffStatus');
        $oldStatus = $user->staffStatus->status ?? 'available';

        $user->staffStatus->update(['status' => $request->status]);

        StatusLog::create([
            'user_id'    => $user->id,
            'old_status' => $oldStatus,
            'new_status' => $request->status,
        ]);

        return back()->with('success', 'Status updated.');
    }
}