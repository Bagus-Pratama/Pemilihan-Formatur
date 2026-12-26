@extends('layouts.app')

@section('title', 'Generator Token')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h4 class="mb-1">Generator Token Pemilih</h4>
                    <p class="text-muted mb-4">
                        Buat token untuk peserta pemilihan formatur.
                    </p>

                    <div class="row mb-4">
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <small class="text-muted">Total Kuota</small>
                                <h3>{{ $total }}</h3>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="border rounded p-3">
                                <small class="text-muted">Sisa Kuota</small>
                                <h3>{{ $remaining }}</h3>
                            </div>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if (session('generated_tokens'))
                        <div class="alert alert-success">
                            Token berhasil dibuat!
                        </div>

                        <div class="border rounded p-3 mb-4">
                            <h6>Token yang dihasilkan</h6>

                            @foreach (session('generated_tokens') as $token)
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <code>{{ $token }}</code>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('voters.generate') }}"
                          method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="amount" class="form-label">
                                Jumlah Token
                            </label>

                            <input
                                type="number"
                                name="amount"
                                id="amount"
                                class="form-control"
                                min="1"
                                max="{{ $remaining }}"
                                value="{{ old('amount', 1) }}"
                                required
                                @disabled($remaining <= 0)
                            >

                            <small class="text-muted">
                                Minimal 1, maksimal {{ $remaining }} token.
                            </small>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                            @disabled($remaining <= 0)
                        >
                            Generate Token
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
