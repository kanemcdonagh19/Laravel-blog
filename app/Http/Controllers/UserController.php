<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $inputs = $request->validate([
            "email"=> ["required","email", Rule::unique('users', 'email')],
            "password"=> ["required","min:8", "max:200"],
            "name" => ["required", "min:3", "max:14", Rule::unique('users', 'name')] 
        ]);

        $inputs['password'] = bcrypt($inputs['password']);
        $user = User::create($inputs);

        Auth::login($user);

        return redirect('/');
    }

    public function logout()
    {
        Auth::logout();
        return redirect("/");
    }

    public function login(Request $request)
    {
        $inputs = $request->validate([
            "loginName" => ["required"],
            "loginPassword" => ["required"]
        ]);

        if(Auth::attempt(['name' => $inputs['loginName'], 'password' => $inputs['loginPassword']])) {
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors([
            'loginName' => 'The provided credentials do not match our records.',
        ]);
    }
}
