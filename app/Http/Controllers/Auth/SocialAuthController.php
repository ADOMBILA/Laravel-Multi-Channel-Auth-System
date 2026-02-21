<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;

class SocialAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
{
    $googleUser = Socialite::driver('google')->user();

    // Email verification check
    if (!isset($googleUser->user['email_verified']) || $googleUser->user['email_verified'] != true) {
        abort(403, 'Email not verified by Google.');
    }

    // Existing logic for user creation/login
    $user = User::where('google_id', $googleUser->id)
        ->orWhere('email', $googleUser->email)
        ->first();

    if (!$user) {
        $user = User::create([
            'name' => $googleUser->name,
            'email' => $googleUser->email,
            'google_id' => $googleUser->id,
            'password' => Hash::make(uniqid()),
        ]);
    } else {
        if (!$user->google_id) {
            $user->update(['google_id' => $googleUser->id]);
        }
    }

    Auth::login($user);

    return redirect()->intended('/dashboard');
}

}
