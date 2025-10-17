@extends('layouts.auth')

@section('title', 'Daftar - Akirah')

@section('content')
<div class="max-w-md lg:max-w-3xl w-full bg-white rounded-lg shadow-md overflow-hidden" style="height: 580px;">
    <div class="flex flex-col lg:flex-row h-full">
        
        <div class="lg:w-2/5 bg-gradient-to-b from-blue-600 to-blue-700 text-white p-8 lg:p-10 flex flex-col">
            <div class="flex-shrink-0">
                <h1 class="text-5xl font-bold tracking-tight mb-8">AKIRAH</h1>
            </div>
            
            <div class="flex-shrink-0 mb-8">
                <div class="flex items-center space-x-2 mb-3">
                    <div id="step1-dot" class="w-3 h-3 rounded-full bg-blue-400"></div>
                    <span id="step1-text" class="text-blue-200 text-sm">Informasi Akun</span>
                </div>
                <div class="flex items-center space-x-2 mb-3">
                    <div id="step2-dot" class="w-3 h-3 rounded-full bg-blue-300 opacity-50"></div>
                    <span id="step2-text" class="text-blue-200 text-sm opacity-70">Data Pribadi</span>
                </div>
                <div class="flex items-center space-x-2 mb-3">
                    <div id="step3-dot" class="w-3 h-3 rounded-full bg-blue-300 opacity-50"></div>
                    <span id="step3-text" class="text-blue-200 text-sm opacity-70">Alamat</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div id="step4-dot" class="w-3 h-3 rounded-full bg-blue-300 opacity-50"></div>
                    <span id="step4-text" class="text-blue-200 text-sm opacity-70">Konfirmasi</span>
                </div>
            </div>
            
            <div class="flex-grow"></div>
            
            <div class="flex-shrink-0">
                <h2 class="text-2xl font-semibold leading-tight">Mulai Perjalanan Finansial Anda</h2>
                <p class="text-blue-100 text-sm leading-relaxed opacity-90">
                    Bergabung dengan komunitas syariah masa depan
                </p>
            </div>
        </div>
        
        <div class="lg:w-3/5 p-8 lg:p-10 flex flex-col overflow-y-auto">
            <form method="POST" action="{{ route('register') }}" id="registerForm" class="space-y-4">
                @csrf
                
                <!-- Step 1: Account Information -->
                <div id="step1" class="step active">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Informasi Akun</h2>
                        <p class="text-gray-600 text-base">Langkah 1 dari 4 - Buat informasi login Anda</p>
                    </div>

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <!-- Email -->
                    <div>
                        <label class="block text-gray-800 font-medium mb-2 text-base">Email *</label>
                        <input type="email" name="email" id="email"
                                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                placeholder="contoh@email.com" 
                                value="{{ old('email') }}"
                                required>
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label class="block text-gray-800 font-medium mb-2 text-base">Kata Sandi *</label>
                        <input type="password" name="password" id="password"
                                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                placeholder="••••••••" 
                                required>
                    </div>
                    
                    <!-- Confirm PW -->
                    <div>
                        <label class="block text-gray-800 font-medium mb-2 text-base">Konfirmasi Kata Sandi *</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                placeholder="••••••••" 
                                required>
                    </div>
                
                    <div class="flex justify-end mt-6">
                        <button type="button" onclick="showStep(2)" 
                                class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.01] shadow-md hover:shadow-lg">
                            Selanjutnya →
                        </button>
                    </div>
                </div>

                <!-- Step 2: DP -->
                <div id="step2" class="step hidden">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Data Pribadi</h2>
                        <p class="text-gray-600 text-base">Langkah 2 dari 4 - Lengkapi data diri Anda</p>
                    </div>

                    <div class="space-y-4">
                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-gray-800 font-medium mb-2 text-base">Nama Lengkap *</label>
                            <input type="text" name="name" id="name"
                                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                    placeholder="Nama lengkap Anda" 
                                    value="{{ old('name') }}"
                                    required>
                        </div>
                        
                        <!-- Nomor Telepon -->
                        <div>
                            <label class="block text-gray-800 font-medium mb-2 text-base">Nomor Telepon *</label>
                            <input type="tel" name="phone" id="phone"
                                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                    placeholder="08xxxxxxxxxx" 
                                    value="{{ old('phone') }}"
                                    required>
                        </div>
                        
                        <div class="flex justify-between mt-6">
                            <button type="button" onclick="showStep(1)" 
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold py-3 px-6 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.01]">
                                ← Kembali
                            </button>
                            <button type="button" onclick="showStep(3)" 
                                    class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.01] shadow-md hover:shadow-lg">
                                Selanjutnya →
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Info alamat -->
                <div id="step3" class="step hidden">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Alamat Lengkap</h2>
                        <p class="text-gray-600 text-base">Langkah 3 dari 4 - Lengkapi alamat Anda</p>
                    </div>

                    <div class="space-y-4">
                        <!-- Provinsi -->
                        <div>
                            <label class="block text-gray-800 font-medium mb-2 text-base">Provinsi *</label>
                            <input type="text" name="province" id="province"
                                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                    placeholder="Provinsi" 
                                    value="{{ old('province') }}"
                                    required>
                        </div>
                        
                        <!-- Kota -->
                        <div>
                            <label class="block text-gray-800 font-medium mb-2 text-base">Kota *</label>
                            <input type="text" name="city" id="city"
                                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                    placeholder="Kota" 
                                    value="{{ old('city') }}"
                                    required>
                        </div>
                        
                        <!-- Kecamatan -->
                        <div>
                            <label class="block text-gray-800 font-medium mb-2 text-base">Kecamatan *</label>
                            <input type="text" name="kecamatan" id="kecamatan"
                                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                    placeholder="Kecamatan" 
                                    value="{{ old('kecamatan') }}"
                                    required>
                        </div>
                        
                        <!-- Kelurahan -->
                        <div>
                            <label class="block text-gray-800 font-medium mb-2 text-base">Kelurahan *</label>
                            <input type="text" name="kelurahan" id="kelurahan"
                                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200"
                                    placeholder="Kelurahan" 
                                    value="{{ old('kelurahan') }}"
                                    required>
                        </div>
                        
                        <!-- Alamat -->
                        <div>
                            <label class="block text-gray-800 font-medium mb-2 text-base">Alamat Lengkap *</label>
                            <textarea name="alamat" id="alamat" rows="3"
                                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-700 placeholder-gray-400 text-base transition-all duration-200 resize-none"
                                    placeholder="Alamat lengkap (jalan, nomor rumah, RT/RW)"
                                    required>{{ old('alamat') }}</textarea>
                        </div>
                    
                        <div class="flex justify-between mt-6">
                            <button type="button" onclick="showStep(2)" 
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold py-3 px-6 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.01]">
                                ← Kembali
                            </button>
                            <button type="button" onclick="showStep(4)" 
                                    class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.01] shadow-md hover:shadow-lg">
                                Selanjutnya →
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Confirmation -->
                <div id="step4" class="step hidden">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Konfirmasi</h2>
                        <p class="text-gray-600 text-base">Langkah 4 dari 4 - Tinjau dan kirim data Anda</p>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-gray-800 mb-3">Ringkasan Data Anda:</h3>
                            <div id="dataReview" class="text-sm text-gray-600 space-y-2">
                                <!-- data diisi dari js-->
                            </div>
                        </div>
                        
                        <div class="flex items-start mt-4">
                            <input type="checkbox" name="terms" id="terms" class="mt-1 mr-3" required>
                            <label for="terms" class="text-gray-700 text-sm">
                                Saya setuju dengan <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Syarat & Ketentuan</a> dan <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Kebijakan Privasi</a> Akirah
                            </label>
                        </div>
                        
                        <div class="flex justify-between mt-6">
                            <button type="button" onclick="showStep(3)" 
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold py-3 px-6 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.01]">
                                ← Kembali
                            </button>
                            <button type="submit"
                                    class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-3 px-6 rounded-lg text-base transition-all duration-200 transform hover:scale-[1.01] shadow-md hover:shadow-lg">
                                ✓ Daftar Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            
            <div class="text-center mt-8">
                <p class="text-gray-600 text-base">
                    Sudah memiliki akun? 
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-base ml-1 transition-colors duration-200">
                        Masuk di sini
                    </a>
                </p>
            </div>
            <div class="text-center mt-8 pt-6 border-t border-gray-200">
                <p class="text-gray-500 text-sm mb-1">Diberdayakan oleh</p>
                <p class="text-gray-700 font-bold text-base">Mikro Syariah</p>
            </div>
        </div>
    </div>
</div>

<script>
    function showStep(step) {
        document.querySelectorAll('.step').forEach(s => {
            s.classList.add('hidden');
            s.classList.remove('active');
        });
        
        const currentStep = document.getElementById('step' + step);
        currentStep.classList.remove('hidden');
        currentStep.classList.add('active');
        
        updateProgress(step);
        
        if (step === 4) {
            updateDataReview();
        }

        document.querySelector('.overflow-y-auto').scrollTop = 0;
    }

    function updateProgress(currentStep) {
        for (let i = 1; i <= 4; i++) {
            const dot = document.getElementById('step' + i + '-dot');
            const text = document.getElementById('step' + i + '-text');
            
            if (i <= currentStep) {
                dot.classList.remove('bg-blue-300', 'opacity-50');
                dot.classList.add('bg-blue-400');
                text.classList.remove('opacity-70');
            } else {
                dot.classList.remove('bg-blue-400');
                dot.classList.add('bg-blue-300', 'opacity-50');
                text.classList.add('opacity-70');
            }
        }
    }

    function updateDataReview() {
        const reviewDiv = document.getElementById('dataReview');
        const email = document.getElementById('email').value;
        const name = document.getElementById('name').value;
        const phone = document.getElementById('phone').value;
        const province = document.getElementById('province').value;
        const city = document.getElementById('city').value;
        const kecamatan = document.getElementById('kecamatan').value;
        const kelurahan = document.getElementById('kelurahan').value;
        const alamat = document.getElementById('alamat').value;
        
        let reviewHTML = `
            <p><strong>Email:</strong> ${email || '-'}</p>
            <p><strong>Nama Lengkap:</strong> ${name || '-'}</p>
            <p><strong>Nomor Telepon:</strong> ${phone || '-'}</p>
            <p><strong>Alamat:</strong> ${alamat || '-'}</p>
            <p><strong>Lokasi:</strong> ${kelurahan || '-'}, ${kecamatan || '-'}, ${city || '-'}, ${province || '-'}</p>
        `;
        
        reviewDiv.innerHTML = reviewHTML;
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateProgress(1);
    });
</script>
@endsection