<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SmsResetController extends Controller
{
    //
    public function sendCode(Request $request)
{
    $request->validate([
        'phone' => ['required', 'string']
    ]);

    $user = User::where('phone', $request->phone)->first();

    if (!$user) {
        return back()->withErrors(['phone' => 'If the phone exists, a code will be sent.']);
    }

    $token = rand(100000, 999999); // 6-digit OTP

    DB::table('password_reset_tokens')->updateOrInsert(
        ['email' => $user->email],
        [
            'token' => Hash::make($token),
            'created_at' => Carbon::now()
        ]
    );

    // Send SMS via Arkesel
    Http::withHeaders([
        'api-key' => env('ARKESEL_API_KEY'),
    ])->post('https://sms.arkesel.com/sms/api', [
        'sender' => 'YourApp',
        'message' => "Your reset code is: $token",
        'recipients' => [$user->phone],
    ]);

    return redirect('/reset-password/sms')->with('phone', $user->phone);
}

public function resetPassword(Request $request)
{
    $request->validate([
        'phone' => ['required'],
        'token' => ['required'],
        'password' => ['required', 'confirmed'],
    ]);

    $user = User::where('phone', $request->phone)->first();

    if (!$user) {
        return back()->withErrors(['phone' => 'Invalid request']);
    }

    $record = DB::table('password_reset_tokens')
        ->where('email', $user->email)
        ->first();

    if (!$record) {
        return back()->withErrors(['token' => 'Invalid or expired token']);
    }

    // Check expiration (10 minutes)
    if (Carbon::parse($record->created_at)->addMinutes(10)->isPast()) {
        return back()->withErrors(['token' => 'Token expired']);
    }

    if (!Hash::check($request->token, $record->token)) {
        return back()->withErrors(['token' => 'Invalid token']);
    }

    $user->update([
        'password' => Hash::make($request->password)
    ]);

    DB::table('password_reset_tokens')
        ->where('email', $user->email)
        ->delete();

    return redirect('/login')->with('status', 'Password reset successfully');
}


}
