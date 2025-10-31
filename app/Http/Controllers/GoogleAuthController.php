<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Socialite;

class GoogleAuthController extends Controller
{
     public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $user = Socialite::driver('google')->user();
    }
}
