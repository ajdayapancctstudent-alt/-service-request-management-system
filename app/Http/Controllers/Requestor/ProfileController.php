<?php
namespace App\Http\Controllers\Requestor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('department');
        return view('requestor.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        Auth::user()->update($request->only('full_name', 'email'));

        return back()->with('success', 'Profile updated successfully.');
    }
}