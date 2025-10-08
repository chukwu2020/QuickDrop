<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;

class UserController extends Controller
{
    // Static pages
    public function About_us()
    {
        return view('snippets.AboutUs');
    }

    public function contact_us()
    {
        return view('snippets.contact');
    }

    public function Our_services()
    {
        return view('snippets.services');
    }

    public function News_us()
    {
        return view('snippets.news');
    }

    public function track()
    {
        return view('snippets.track');
    }

    public function signup()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration with OTP email verification.
     */
    public function create_user(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:100',
            'username' => 'required|string|unique:users,username|max:255',
            'email'    => 'required|email:rfc,dns|unique:users,email|max:255',
            'phone'    => 'required|string|max:20',
            'country'  => 'nullable|string|max:100',
            'password' => [
                'required',
                'min:8',
                'max:40',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'
            ],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $otp = rand(100000, 999999);

        $user = new User();
        $user->name  = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        
        $user->password = Hash::make($request->password);
        $user->role_as = 0;
        $user->active  = 1;
        $user->email_verification_otp = $otp;
        $user->email_verification_token = Str::random(40);

        if ($user->save()) {
            $verificationUrl = URL::temporarySignedRoute(
                'verify.otp',
                now()->addMinutes(30),
                ['token' => $user->email_verification_token]
            );

            Mail::to($user->email)->send(new OtpMail($otp, $verificationUrl));

            return redirect()->route('verify.otp', ['token' => $user->email_verification_token]);
        }

        return back()->with('error', 'Registration failed. Please try again.');
    }

    /**
     * Show OTP verification form.
     */
    public function showVerifyOtpForm(Request $request, $token)
    {
        $user = User::where('email_verification_token', $token)->firstOrFail();
        $maskedEmail = $this->maskEmail($user->email);

        return view('auth.verify', [
            'token' => $token,
            'email' => $maskedEmail,
        ]);
    }

    /**
     * Handle OTP submission.
     */
    public function submitOtp(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'otp'   => 'required|numeric|digits:6',
        ]);

        $user = User::where('email_verification_token', $request->token)->firstOrFail();

        if ($user->email_verification_otp != $request->otp) {
            return back()->withErrors(['otp' => 'Invalid verification code.']);
        }

        $user->update([
            'email_verified_at'        => now(),
            'email_verification_token' => null,
            'email_verification_otp'   => null,
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
    }

    /**
     * Resend OTP.
     */
    public function resendOtp(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $user = User::where('email_verification_token', $request->token)->firstOrFail();
        $newOtp = rand(100000, 999999);

        $user->update(['email_verification_otp' => $newOtp]);

        $verificationUrl = URL::temporarySignedRoute(
            'verify.otp',
            now()->addMinutes(30),
            ['token' => $user->email_verification_token]
        );

        Mail::to($user->email)->send(new OtpMail($newOtp, $verificationUrl));

        return back()->with('success', 'A new OTP has been sent to your email.');
    }

    /**
     * Mask email for displaying during OTP step.
     */
    private function maskEmail($email)
    {
        $parts = explode('@', $email);
        $username = $parts[0];
        $domain = $parts[1] ?? '';

        $masked = substr($username, 0, 1)
            . str_repeat('*', max(0, strlen($username) - 2))
            . substr($username, -1);

        return $masked . '@' . $domain;
    }
}
