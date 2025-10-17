<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CustomerAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class EmailVerificationController extends Controller
{
    public function showVerificationNotice(Request $request)
    {
        $email = $request->old('email'); 
        
        if (!$email && Auth::check()) {
            $email = Auth::user()->email;
        } elseif (!$email && session('email')) {
            $email = session('email');
        }

        return view('auth.verify-email', compact('email'));
    }

    public function sendVerificationLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = CustomerAdmin::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan dalam sistem.']);
        }

        if ($user->hasVerifiedEmail()) {
            return back()->with('status', 'Email sudah terverifikasi!');
        }

        $token = Str::random(60);
        $user->update([
            'email_verification_token' => $token,
            'email_verification_token_created_at' => now()
        ]);
        //testing terminal nya
        $verificationUrl = route('verification.verify', ['token' => $token]);
        $logContent = "
            =========================================
                EMAIL VERIFICATION LINK GENERATED
            =========================================
            Email: {$request->email}
            Nama: {$user->nama}
            Customer ID: {$user->customer_id}
            Token: {$token}
            Time: " . now()->toDateTimeString() . "
            =========================================
            COPY THIS URL TO VERIFY EMAIL:
            {$verificationUrl}
            =========================================
        ";

        Storage::disk('local')->put('email_verification_link.txt', $logContent);
        echo $logContent;
        error_log($logContent);

        return back()->with('status', 'Link verifikasi email telah dikirim! Silahkan tutup tab ini. (untuk testing Check file: storage/app/email_verification_link.txt atau terminal)')
                    ->with('email', $request->email); // Store email in session
    }

    public function verifyEmail($token)
{
    $user = CustomerAdmin::where('email_verification_token', $token)->first();

    if (!$user) {
        return redirect()->route('verification.notice')
            ->withErrors(['email' => 'Token verifikasi tidak valid atau sudah kedaluwarsa.']);
    }

    if ($user->email_verification_token_created_at) {
        $tokenCreatedAt = $user->email_verification_token_created_at instanceof Carbon 
            ? $user->email_verification_token_created_at 
            : Carbon::parse($user->email_verification_token_created_at);
        
        if ($tokenCreatedAt->diffInHours(now()) > 24) {
            return redirect()->route('verification.notice')
                ->withErrors(['email' => 'Token verifikasi sudah kedaluwarsa. Silakan request link verifikasi lagi.']);
        }
    }

    $user->markEmailAsVerified();
    $successContent = "
        =========================================
             EMAIL VERIFICATION SUCCESSFUL 
        =========================================
        Email: {$user->email}
        User: {$user->nama}
        Customer ID: {$user->customer_id}
        Verified at: " . now()->toDateTimeString() . "
        =========================================
    ";

    Storage::disk('local')->put('email_verification_success.txt', $successContent);
    echo $successContent;
    error_log($successContent);

    // Redirect to success page instead of login
    return redirect()->route('verification.success')
        ->with('verified_email', $user->email)
        ->with('verified_user', $user->nama);
}

    public function resendVerificationLink(Request $request)
    {
        return $this->sendVerificationLink($request);
    }

    public function changeEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $request->session()->forget('email');
        return $this->sendVerificationLink($request);
    }
    public function showSuccessPage()
    {
        return view('auth.verification-success');
    }
}