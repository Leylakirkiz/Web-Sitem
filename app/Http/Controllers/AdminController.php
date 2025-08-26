<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\AdminModel;

class AdminController extends Controller
{
    public function girisform(){
        return view("admingiris");
    }
    
    public function giris(Request $request){
        $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

      if (Auth::attempt($credentials)) {
        $request->session()->regenerate(); //oturum yeniledi
        return view('yönetimpaneli');//istenilen sayfaya gidiyor
    }

    // aynı sayfaya yönlendirdi.
    return back()->with('error','E posta veya şifre hatalı');

    
   
    }

 }
