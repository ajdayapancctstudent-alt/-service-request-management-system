<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'portal'   => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $portal      = $request->portal;

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is inactive.']);
            }

            // Check portal match
            $isStaff = in_array($user->role, ['it_head', 'it_staff']);

            if ($portal === 'requestor' && $user->role !== 'requestor') {
                Auth::logout();
                return back()->withErrors(['email' => 'Invalid portal for this account.']);
            }

            if ($portal === 'staff' && !$isStaff) {
                Auth::logout();
                return back()->withErrors(['email' => 'Invalid portal for this account.']);
            }

            $request->session()->regenerate();
            return $this->redirectByRole($user->role);
        }

        return back()->withErrors(['email' => 'Invalid email or password.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectByRole($role)
    {
        return match($role) {
            'requestor' => redirect()->route('requestor.dashboard'),
            default     => redirect()->route('staff.dashboard'),
        };
    }
}