<?php
namespace App\Http\Controllers\ItStaff;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('creator')
            ->orderByDesc('created_at')
            ->get();

        return view('it-staff.announcements', compact('announcements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'body'          => 'required|string',
            'available_from'  => 'nullable|date',
            'available_until' => 'nullable|date|after_or_equal:available_from',
        ]);


        Announcement::create([
            'title'         => $request->title,
            'body'          => $request->body,
            'available_from'  => $request->available_from ? Carbon::parse($request->available_from,'Asia/Manila') : $now(),
            'available_until' => $request->available_until ? Carbon::parse($request->available_until,'Asia/Manila') : $now()->addHours(24),
            'is_active'     => true,
            'created_by'    => Auth::id(),
        ]);

        return back()->with('success','Announcement Posted.');
    }

    public function toggle($id)
    {
        $ann = Announcement::findOrFail($id);
        $ann->update(['is_active' => !$ann->is_active]);

        return back()->with('success',$ann->is_active ? 'Announcement Activated.': 'Announcement Deactivated.');
    }

    public function destroy($id)
    {
        Announcement::findOrFail($id)->delete();

        return back()->with('success','Announcement Deleted.');
    }
}