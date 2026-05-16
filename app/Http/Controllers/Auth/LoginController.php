<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Hospital;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        // dd('hellop');
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            // if (!$user->email_verified_at) {
            //     return redirect()->back()->with('error', 'Please verify your email before logging in.');
            // }

            Auth::login($user,true);

            if ($user->role == 0) {
                return redirect('admin/dashboard')->with('message', 'Welcome Dr. '.$user->name . ' !');
            } else {
                return redirect('admin/dashboard')->with('message', 'Welcome '.$user->name . ' (Receptionist)!');
            }
        }

        return redirect()->back()->with('error', 'Invalid credentials');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }

    
  


}
