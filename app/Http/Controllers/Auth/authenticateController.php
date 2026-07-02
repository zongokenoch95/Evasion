<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

class authenticateController extends Controller
{
    public function register(){
        return view ('auth/register');
    }
    public function login(){
        return view ('auth/login');
    }
    public function addUser(Request $request){
        $request->validate([
            'firstname'=> 'required|string',
            'lastname'=> 'required|string',
            'email'=> 'required|email|unique:users',
            'password'=> 'required|string',
        ]);
        User::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 3
        ]);
        return redirect()->route('seConnecter');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8'],
        ]);
 
        if (Auth::attempt($credentials) && Auth::user()->role_id === 1) {
            $request->session()->regenerate();
            return redirect()->route('userManage.index');
        } elseif (Auth::attempt($credentials) && Auth::user()->role_id === 2) {
            return redirect()->route('userManage.index');
        } elseif (Auth::attempt($credentials) && Auth::user()->role_id === 3) {
            return redirect()->route('accueil');
        } else {
            return back()->with([
                'error' => 'Vos identifiants sont incorrects',
            ]);
        }
    }
   
}
