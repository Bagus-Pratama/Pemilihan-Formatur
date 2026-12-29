@extends('layouts.app')

@section('title', 'Validasi Token')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        {{-- Logo organisasi --}}
                        <div class="d-flex justify-content-center mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="
                                    width: 110px;
                                    height: 110px;
                                    background: #ffffff;
                                    border: 2px solid #078B4B;
                                    box-shadow: 0 3px 10px rgba(7, 139, 75, 0.12);
                                ">
                                <img src="{{ asset('images/Logo_Nasyiatul_Aisyiyah-transparan.png') }}" alt="Logo Nasyiatul Aisyiyah"
                                    style="
                                        width: 85px;
                                        height: 85px;
                                        object-fit: contain;
                                    ">
                            </div>
                        </div>
                        <h4 class="mb-2 text-center">Pemilihan Formatur</h4>
                        <p class="text-muted text-center">
                            Masukkan token rahasia untuk melanjutkan.
                        </p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif


                        <form action="{{ route('vote.validate') }}" method="POST">
                            @csrf

                            <label class="form-label">Masukkan Token Pemilihan</label>

                            <div class="d-flex gap-2 justify-content-center mb-3">
                                @for ($i = 0; $i < 6; $i++)
                                    <input type="text" class="form-control text-center token-box otp-input"
                                        maxlength="1" inputmode="numeric" autocomplete="off" required>
                                @endfor
                            </div>

                            <input type="hidden" name="token" id="token">

                            <button type="submit" class="btn btn-primary w-100">
                                Masuk
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const otpInputs = document.querySelectorAll('.otp-input');
            const tokenInput = document.querySelector('#token');

            function updateToken() {
                tokenInput.value = Array.from(otpInputs)
                    .map(input => input.value)
                    .join('');
            }

            otpInputs.forEach((input, index) => {

                // Hanya menerima angka
                input.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(-1);

                    if (this.value && otpInputs[index + 1]) {
                        otpInputs[index + 1].focus();
                    }

                    updateToken();
                });

                // Backspace kembali ke kotak sebelumnya
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && !this.value && otpInputs[index - 1]) {
                        otpInputs[index - 1].focus();
                    }

                    if (e.key === 'ArrowLeft' && otpInputs[index - 1]) {
                        otpInputs[index - 1].focus();
                    }

                    if (e.key === 'ArrowRight' && otpInputs[index + 1]) {
                        otpInputs[index + 1].focus();
                    }
                });

                // Paste langsung mengisi semua kotak
                input.addEventListener('paste', function(e) {
                    e.preventDefault();

                    const pastedData = e.clipboardData
                        .getData('text')
                        .replace(/\D/g, '')
                        .slice(0, 6);

                    if (!pastedData) return;

                    otpInputs.forEach((otp, i) => {
                        otp.value = pastedData[i] || '';
                    });

                    const focusIndex = Math.min(pastedData.length, 5);
                    otpInputs[focusIndex].focus();

                    updateToken();
                });
            });
        });
    </script>
@endsection
