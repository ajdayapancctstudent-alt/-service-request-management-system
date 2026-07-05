<?php
namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\ItStaffStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        $accounts    = User::with('department')->orderBy('role')->orderBy('full_name')->get();
        $departments = Department::orderBy('name')->get();
        return view('it-head.accounts', compact('accounts', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name'     => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'role'          => 'required|in:it_head,it_staff,requestor',
            'department_id' => 'required|exists:departments,id',
        ]);

        $user = User::create([
            'full_name'     => $request->full_name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => $request->role,
            'department_id' => $request->department_id,
        ]);

        if (in_array($user->role, ['it_staff', 'it_head'])) {
            ItStaffStatus::create([
                'user_id' => $user->id,
                'status'  => 'available',
            ]);
        }

        return back()->with('success', 'Account created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name'     => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email,' . $id,
            'department_id' => 'required|exists:departments,id',
        ]);

        User::findOrFail($id)->update($request->only('full_name', 'email', 'department_id'));

        return back()->with('success', 'Account updated.');
    }

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|min:6',
        ]);

        User::findOrFail($id)->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password reset successfully.');
    }

    public function destroy($id)
    {
        if ($id == auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        User::findOrFail($id)->update(['is_active' => false]);

        return back()->with('success', 'Account deactivated.');
    }
}