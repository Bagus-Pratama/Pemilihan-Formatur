@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')

    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="card border-0 shadow-lg" style="width: 100%; max-width: 430px; border-radius: 16px;">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">
                    <div class="rounded-circle d-inline-flex
                                align-items-center justify-content-center mb-3"
                        style="width: 80px; height: 80px;">

                        <img src="{{ asset('images/Logo_Nasyiatul_Aisyiyah-transparan.png') }}"
                            alt="Logo"
                            style="width: 65px; height: 65px; object-fit: contain;">
                    </div>

                    <h3 class="fw-bold mb-1">Admin Login</h3>

                    <p class="text-muted small mb-0">
                        Silakan masuk untuk mengelola pemilihan formatur.
                    </p>
                </div>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf

                    {{-- Email --}}
                    <div class="form-floating mb-3">
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com"
                            autocomplete="username" required>

                        <label for="email">Email</label>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-floating mb-4">
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" placeholder="Password"
                            autocomplete="current-password" required>

                        <label for="password">Password</label>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Login
                    </button>
                </form>
                <div class="text-center mt-4">
                    <small class="text-muted">
                        Sistem Pemilihan Formatur
                    </small>
                </div>

            </div>
        </div>

    </div>

@endsection
