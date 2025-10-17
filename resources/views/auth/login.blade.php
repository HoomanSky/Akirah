@extends('layouts.auth')

@section('title', 'Masuk - Akirah')

@section('content')
<div class="max-w-md lg:max-w-3xl w-full bg-white rounded-lg shadow-md overflow-hidden" style="height: 580px;">
    <div class="flex flex-col lg:flex-row h-full">
        <div class="lg:w-2/5 bg-gradient-to-b from-blue-600 to-blue-700 text-white p-8 lg:p-10 flex flex-col">
            <div class="flex-shrink-0">
                <h1 class="text-5xl font-bold tracking-tight">AKIRAH</h1>
            </div>
            
            <div class="flex-grow flex items-center">
                <div>
                    <h2 class="text-3xl font-semibold mb-2 leading-tight">Wujudkan Kemerdekaan Finansial Anda</h2>
                    <p class="text-blue-100 text-xs leading-relaxed opacity-90">
                        Bersama ekonomi syariah, membangun Indonesia yang mandiri dan sejahtera.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="lg:w-3/5 p-8 lg:p-10 flex flex-col">
            <div class="flex-shrink-0"></div>
            
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Selamat Datang Kembali</h2>
                <p class="text-gray-600 text-base">Silakan masuk untuk melanjutkan.</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                
                <!-- Email dan Kode Anggota -->
                <div>
                    <label class="block text-gray-800 font-medium mb-2 text-base">Email</label>
                    <div class="relative">
                        <input type="text" name="email" id="email"
                                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                placeholder="contoh@email.com" 
                                value="{{ old('email') }}"
                                required
                                autofocus>
                    </div>
                </div>
                
                <!-- Password -->
                <div>
                    <label class="block text-gray-800 font-medium mb-2 text-base">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                placeholder="••••••••" 
                                required>
                    </div>
                </div>
                
                <div class="flex justify-between items-center">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="remember" id="remember" class="custom-checkbox" {{ old('remember') ? 'checked' : '' }}>
                        <span class="text-gray-700 font-medium text-base">Ingat saya</span>
                    </label>
                    
                    <a href="{{ route('password.request') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm transition-colors duration-200">
                        Lupa Kata Sandi?
                    </a>
                </div>
                
                <div class="my-5"></div>
                
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-4 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.01] shadow-md hover:shadow-lg">
                    MASUK
                </button>
            </form>
            
            <div class="text-center mt-8">
                <p class="text-gray-600 text-base">
                    Belum menjadi anggota? 
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-base ml-1 transition-colors duration-200">
                        Daftar di sini
                    </a>
                </p>
            </div>
            
            <div class="text-center mt-2 pt-6">
                <p class="text-gray-500 text-sm mb-1">Diberdayakan oleh</p>
                <p class="text-gray-700 font-bold text-base">Mikro Syariah</p>
            </div>
        </div>
    </div>
</div>
@endsection