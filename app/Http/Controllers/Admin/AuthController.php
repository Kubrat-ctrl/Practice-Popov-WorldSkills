<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('login'); }

    public function login(Request $request)
    {
        if (Auth::guard('organizer')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('events.index');
        }
        return back()->withInput($request->only('email'))
            ->withErrors(['login' => 'Email or password not correct']);
    }

    public function logout(Request $request)
    {
        Auth::guard('organizer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
