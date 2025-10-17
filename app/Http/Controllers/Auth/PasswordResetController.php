<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CustomerAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class PasswordResetController extends Controller
{
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = CustomerAdmin::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan dalam sistem.']);
        }

        $token = Str::random(60);
        
        $user->update([
            'reset_token' => $token,
            'reset_token_created_at' => now()
        ]);

        $resetUrl = route('password.reset', ['token' => $token]);

        // buat testing terminal
        $logContent = "
        =========================================
            PASSWORD RESET LINK GENERATED 
        =========================================
        Email: {$request->email}
        Nama: {$user->nama}
        Customer ID: {$user->customer_id}
        Token: {$token}
        Time: " . now()->toDateTimeString() . "
        =========================================
        COPY THIS URL TO TEST PASSWORD RESET:
        {$resetUrl}
        =========================================
    ";

        \Storage::disk('local')->put('password_reset_link.txt', $logContent);
        
        echo $logContent;
        error_log($logContent);

        return back()->with('status', 'Link reset password telah dibuat! silahkan tutup tab ini. (untuk testing Check file: storage/app/password_reset_link.txt atau terminal)');
    }

    public function showResetPassword($token)
    {
        $user = CustomerAdmin::where('reset_token', $token)->first();

        if (!$user) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Token reset tidak valid atau sudah kedaluwarsa.']);
        }

        if ($user->reset_token_created_at) {
            $tokenCreatedAt = $user->reset_token_created_at instanceof \Carbon\Carbon 
                ? $user->reset_token_created_at 
                : \Carbon\Carbon::parse($user->reset_token_created_at);
            
            if ($tokenCreatedAt->diffInHours(now()) > 24) {
                return redirect()->route('password.request')
                    ->withErrors(['email' => 'Token reset sudah kedaluwarsa. Silakan request reset password lagi.']);
            }
        }

        return view('auth.reset-password', [
            'token' => $token, 
            'email' => $user->email
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = CustomerAdmin::where('email', $request->email)
                            ->where('reset_token', $request->token)
                            ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Token atau email tidak valid.']);
        }

        if ($user->reset_token_created_at) {
            $tokenCreatedAt = $user->reset_token_created_at instanceof \Carbon\Carbon 
                ? $user->reset_token_created_at 
                : \Carbon\Carbon::parse($user->reset_token_created_at);
            
            if ($tokenCreatedAt->diffInHours(now()) > 24) {
                return redirect()->route('password.request')
                    ->withErrors(['email' => 'Token reset sudah kedaluwarsa. Silakan request reset password lagi.']);
            }
        }

        $user->update([
            'password' => Hash::make($request->password),
            'reset_token' => null,
            'reset_token_created_at' => null
        ]);

        Log::channel('single')->info("\n\n");
        Log::channel('single')->info("=========================================");
        Log::channel('single')->info(" PASSWORD RESET SUCCESSFUL ");
        Log::channel('single')->info("=========================================");
        Log::channel('single')->info("Email: " . $request->email);
        Log::channel('single')->info("User: " . $user->nama);
        Log::channel('single')->info("Customer ID: " . $user->customer_id);
        Log::channel('single')->info("Reset at: " . now()->toDateTimeString());
        Log::channel('single')->info("=========================================\n\n");

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    }
}