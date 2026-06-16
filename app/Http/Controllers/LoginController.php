<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        $data = array (
          'title' => 'Login Page'
        );
        $styleFiles = array (
            'style' => asset('style/style.css')
        );

        return view('login-page', $data, $styleFiles);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required',
            'password'=>'required'
        ],[
            'email.required'=>'Email wajib diisi',
            'password.required'=>'Password wajib diisi',
        ]);

        $infologin = [
            'email'=>$request->email,
            'password'=>$request->password   
        ];

        if(Auth::attempt($infologin)){
            //Jika otentikasi berhasil
            return view('home-page');
        }else{
            // Jika otentikasi gagal
            return 'Tidak berhasil login';
        }
    }   
}