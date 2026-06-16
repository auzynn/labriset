<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $user = Socialite::driver('google')->user();

        $finduser = User::where('google_id', $user->id)->first();

        if ($finduser) {
            Auth::login($finduser);
            return redirect('/');
            
        } else {
            $newUser = User::updateOrCreate([
                'email' => $user->email,
            ],[
                'name' => $user->name,
                'google_id' => $user->id,
            ]);

            Auth::login($newUser);
        }

        return redirect()->intended('/');
    }
}