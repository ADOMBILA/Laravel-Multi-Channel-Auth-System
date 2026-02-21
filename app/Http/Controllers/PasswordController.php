<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    //


public function showSmsRequestForm()
{
    return view('auth.passwords.sms-request');
}

public function sendSmsCode(Request $request)
{
    $request->validate([
        'phone' => 'required|string',
    ]);

    $user = User::where('phone', $request->phone)->first();

    if (!$user) {
        return back()->withErrors(['phone' => 'If the phone exists, a code will be sent.']);
    }

    // Generate 6-digit OTP
    $code = rand(100000, 999999);

    // Normalize Ghana phone format (024xxxxxxx → 23324xxxxxxx)
    $phone = ltrim($user->phone, '0');
    $phone = '233' . $phone;

    // Store hashed OTP + expiry
    $user->update([
        'sms_reset_code' => Hash::make($code),
        'sms_reset_expires_at' => now()->addMinutes(10),
    ]);

    $message = "Your password reset code is: {$code}";

    try {
        $response = Http::withHeaders([
            'api-key' => config('services.arkesel.api_key'),
        ])->post('https://sms.arkesel.com/api/v2/sms/send', [
            'sender' => config('services.arkesel.sender'),
            'message' => $message,
            'recipients' => [$phone],
        ]);

        if (!$response->successful()) {
            Log::error('Arkesel SMS failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return back()->withErrors(['phone' => 'SMS could not be sent. Try again later.']);
        }

    } catch (\Exception $e) {
        Log::error('Arkesel exception', [
            'message' => $e->getMessage(),
        ]);

        return back()->withErrors(['phone' => 'SMS service error. Try again later.']);
    }

    Session::put('sms_reset_phone', $user->phone);

    return redirect('/password/sms/verify')
        ->with('success', 'Verification code sent successfully.');
}

public function showSmsVerifyForm()
{
    return view('auth.passwords.sms-verify');
}

public function verifySmsCode(Request $request)
{
    $request->validate([
        'code' => 'required'
    ]);

    $phone = Session::get('sms_reset_phone');
    $user = User::where('phone', $phone)->first();

    if (!$user ||
        !$user->sms_reset_code ||
        !Hash::check($request->code, $user->sms_reset_code) ||
        now()->greaterThan($user->sms_reset_expires_at)) {

        return back()->withErrors(['code' => 'Invalid or expired code']);
    }

    return view('auth.passwords.sms-reset');
}

public function resetWithSms(Request $request)
{
    $request->validate([
        'password' => 'required|confirmed|min:8'
    ]);

    $phone = Session::get('sms_reset_phone');
    $user = User::where('phone', $phone)->first();

    $user->update([
        'password' => Hash::make($request->password),
        'sms_reset_code' => null,
        'sms_reset_expires_at' => null,
    ]);

    Session::forget('sms_reset_phone');

    return redirect('/login')->with('success', 'Password reset successful');
}


}
