@extends('layouts.auth')

@section('title', 'Verifikasi Berhasil - Akirah')

@section('content')
<div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-8 text-center">
        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold mb-2">Verifikasi Berhasil!</h1>
        <p class="text-blue-100 text-sm">Email Anda telah berhasil diverifikasi</p>
    </div>

    <div class="p-8 text-center">
        <div class="mb-6">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>

        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Selamat!</h2>
            <p class="text-gray-600 text-base mb-4">
                Email Anda telah berhasil diverifikasi. Sekarang Anda dapat mengakses semua fitur sistem.
            </p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 inline-block">
                <p class="text-sm text-blue-800 font-medium">
                    Status: <span class="font-bold">Terverifikasi</span>
                </p>
            </div>
        </div>

        <div class="space-y-4">
            <a href="{{ route('login') }}" 
               class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-4 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.02] shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 block text-center">
                Masuk ke Akun
            </a>

            <a href="{{ route('login') }}" 
               class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-3 px-4 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.02] shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 block text-center">
                Kembali ke Halaman Utama
            </a>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-200">
            <p class="text-gray-500 text-sm">
                Butuh bantuan? 
                <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Hubungi support</a>
            </p>
        </div>

        <div class="mt-6 pt-6 border-t border-gray-200 text-center">
            <p class="text-gray-500 text-sm mb-1">Diberdayakan oleh</p>
            <p class="text-gray-700 font-bold text-base">Mikro Syariah</p>
        </div>
    </div>
</div>
@endsection