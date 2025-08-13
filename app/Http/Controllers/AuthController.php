<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request){

        if($request->hasCookie('user_id') && $request->hasCookie('user_name')){
            return redirect('/dashboard');
        }
        return view('login')->with('error', session('error'));
    }

    public function logout(Request $request){
        return redirect('/login')
        ->withCookie(cookie()->forget('user_id'))
        ->withCookie(cookie()->forget('user_name'))
        ->with('success', 'Successfully Logged Out !');
    }

    public function loginToDashboard(Request $request){
        $request->validate([
            'email' => 'required | email',
            'password' => 'required'
        ]);

        $user = User::where('email',$request->email)->first();

        if(!$user || !Hash::check($request->password, $user->password)){
            return back()->withErrors(["email" => "Invalid Credentials"])->withInput();
        }

        return redirect('/dashboard')
        ->withCookie(cookie('user_id', $user->id), 60)
        ->withCookie(cookie('user_name', $user->name), 60)
        ->with('success', 'Logged In');
    }

    public function registrationPage(){
        return view('registration');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required | string | max:255',
            'email' => 'required | email |unique:users,email',
            'password' => 'required | min:6 | confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        return redirect('/login')->with('success', 'Registration Completed Successfully');
    }
}
