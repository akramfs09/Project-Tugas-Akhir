@extends('layouts.public')

@section('title', 'Verifikasi OTP Reset - HousePoint')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}">
                <h1 class="text-3xl font-bold text-gray-800">HousePoint</h1>
            </a>
            <p class="text-gray-600 mt-2">Verifikasi OTP</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-2xl text-blue-600"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-800 mb-2">Masukkan Kode OTP</h2>
                <p class="text-gray-500 text-sm">
                    Kode telah dikirim ke <strong>{{ $user->email }}</strong>
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Kode berlaku <span class="font-semibold text-blue-600">10 menit</span>
                </p>
            </div>

            <form method="POST" action="{{ route('password.otp.verify') }}" id="otpForm" class="space-y-5">
                @csrf
                
                <div class="flex justify-center gap-2">
                    <input type="text" name="otp[]" maxlength="1" 
                           class="otp-input w-12 h-14 border-2 border-gray-300 rounded-lg text-center text-xl font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none" required>
                    <input type="text" name="otp[]" maxlength="1" 
                           class="otp-input w-12 h-14 border-2 border-gray-300 rounded-lg text-center text-xl font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none" required>
                    <input type="text" name="otp[]" maxlength="1" 
                           class="otp-input w-12 h-14 border-2 border-gray-300 rounded-lg text-center text-xl font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none" required>
                    <input type="text" name="otp[]" maxlength="1" 
                           class="otp-input w-12 h-14 border-2 border-gray-300 rounded-lg text-center text-xl font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none" required>
                    <input type="text" name="otp[]" maxlength="1" 
                           class="otp-input w-12 h-14 border-2 border-gray-300 rounded-lg text-center text-xl font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none" required>
                    <input type="text" name="otp[]" maxlength="1" 
                           class="otp-input w-12 h-14 border-2 border-gray-300 rounded-lg text-center text-xl font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none" required>
                </div>

                <input type="hidden" name="otp" id="otpCombined">

                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-2.5 px-4 rounded-lg hover:bg-blue-700 transition-all font-medium">
                    <i class="fas fa-check-circle mr-2"></i> Verifikasi
                </button>
            </form>

            <div class="mt-4 text-center">
                <p class="text-sm text-gray-500 mb-2">Tidak menerima kode?</p>

                <div id="countdownContainer" class="mb-2">
                    <span class="text-sm text-gray-400">
                        <i class="fas fa-clock mr-1"></i> 
                        Kirim ulang dalam <span id="countdown" class="font-semibold text-blue-600">60</span> detik
                    </span>
                </div>

                <form method="POST" action="{{ route('password.otp.resend') }}" id="resendForm" class="hidden">
                    @csrf
                    <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-redo mr-1"></i> Kirim Ulang Kode
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .otp-input::-webkit-outer-spin-button,
    .otp-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .otp-input[type=text] {
        -moz-appearance: textfield;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const otpInputs = document.querySelectorAll('.otp-input');
        const otpCombined = document.getElementById('otpCombined');
        const otpForm = document.getElementById('otpForm');
        const countdownElement = document.getElementById('countdown');
        const countdownContainer = document.getElementById('countdownContainer');
        const resendForm = document.getElementById('resendForm');

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
                combineOtp();
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && this.value === '' && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedData = (e.clipboardData || window.clipboardData).getData('text');
                const digits = pastedData.replace(/[^0-9]/g, '').split('');
                digits.forEach((digit, i) => {
                    if (otpInputs[i]) otpInputs[i].value = digit;
                });
                combineOtp();
                otpInputs[Math.min(digits.length, otpInputs.length) - 1].focus();
            });
        });

        function combineOtp() {
            let otp = '';
            otpInputs.forEach(input => otp += input.value);
            otpCombined.value = otp;
        }

        otpForm.addEventListener('submit', function(e) {
            combineOtp();
            if (otpCombined.value.length < 6) {
                e.preventDefault();
                alert('Mohon masukkan 6 digit kode OTP.');
            }
        });

        let cooldown = {{ $canResend ? 0 : max(0, (int)$resendCooldown) }};
        
        if (cooldown > 0) {
            startCountdown(cooldown);
        } else {
            showResendButton();
        }

        function startCountdown(seconds) {
            let remaining = Math.max(0, seconds);
            countdownContainer.classList.remove('hidden');
            resendForm.classList.add('hidden');
            countdownElement.textContent = remaining;

            const timer = setInterval(() => {
                remaining--;
                countdownElement.textContent = remaining;
                if (remaining <= 0) {
                    clearInterval(timer);
                    showResendButton();
                }
            }, 1000);
        }

        function showResendButton() {
            countdownContainer.classList.add('hidden');
            resendForm.classList.remove('hidden');
        }
    });
</script>
@endpush
@endsection