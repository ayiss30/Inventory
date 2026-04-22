<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('user_id')) {
            return redirect('/products');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {

            $request->session()->regenerate();

            session([
                'user_id' => $user->id,
                'user_name' => $user->name
            ]);

            return redirect('/products');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}