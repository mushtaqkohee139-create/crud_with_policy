<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\BookController;

class UserController extends Controller
{
   

    public function loginPage(){
        return view('loginPage');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email'=>'required|email',
            'password'=>'required',
        ]);

       // dd($credentials);

        if(Auth::attempt($credentials)){
            //$request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->with('error','Invalid credentials');
    }

    public function dashboardPage(){
        $user = Auth::user();
        $books = $user->books; // Only show current user's books
        return view('dashboard', compact('user','books'));
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('loginPage');
    }
}
