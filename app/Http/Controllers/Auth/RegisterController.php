<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:customer_admin,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'phone' => ['required', 'string', 'max:20'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kelurahan' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'terms' => ['required', 'accepted'],
        ]);

        // Create customer
        $customer = Customer::create([
            'nama_lembaga' => $validated['name'] . ' Institution',
            'nama_pic' => $validated['name'],
            'email_pic' => $validated['email'],
            'nomor_kontak_pic' => $validated['phone'],
            'provinsi' => $validated['province'],
            'kota' => $validated['city'],
            'kecamatan' => $validated['kecamatan'],
            'kelurahan' => $validated['kelurahan'],
            'alamat' => $validated['alamat'],
            'email' => $validated['email'],
            'customer_code' => 'CUST' . time(),
            'status_customer' => 'active',
            'registered_at' => now(),
            'core_price' => 0,
            'member_price' => 0,
            'admin_max' => 1,
            'member_max' => 0,
        ]);
        $verificationToken = Str::random(60);
        $admin = CustomerAdmin::create([
            'customer_id' => $customer->id,
            'global_id' => Str::uuid(),
            'nama' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => null, // Explicitly set to null
            'email_verification_token' => $verificationToken,
            'email_verification_token_created_at' => now(),
        ]);

        $verificationUrl = route('verification.verify', ['token' => $verificationToken]);

        // buat testing terminal
        $logContent = "
            =========================================
            EMAIL VERIFICATION LINK FOR NEW REGISTRATION 
            =========================================
            Email: {$validated['email']}
            Nama: {$validated['name']}
            Customer ID: {$customer->id}
            Token: {$verificationToken}
            Time: " . now()->toDateTimeString() . "
            =========================================
            COPY THIS URL TO VERIFY EMAIL:
            {$verificationUrl}
            =========================================
        ";

        Storage::disk('local')->put('email_verification_link.txt', $logContent);
        echo $logContent;
        error_log($logContent);

        return redirect()->route('verification.notice')
            ->with('status', 'Pendaftaran berhasil! Silakan verifikasi email Anda. Check file: storage/app/email_verification_link.txt')
            ->withInput($request->only('email'));
    }
}