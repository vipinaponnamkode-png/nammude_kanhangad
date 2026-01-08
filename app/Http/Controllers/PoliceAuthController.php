<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

   use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class PoliceAuthController extends Controller
{

    public function loginForm()
    {
        return view('police.login');
    }

    public function login(Request $request)
    {
        $user = DB::table('police_users')
            ->where('username', $request->username)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('police_logged_in', true);
            return redirect('/police/alerts');
        }

        return back()->with('error','Invalid credentials');
    }

    public function logout()
    {
        Session::forget('police_logged_in');
        return redirect('/');
    }
}
 

