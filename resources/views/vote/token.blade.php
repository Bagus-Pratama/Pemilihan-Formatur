@extends('layouts.app')

@section('title', 'Validasi Token')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h4 class="mb-2">Pemilihan Formatur</h4>
                    <p class="text-muted">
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

                        <div class="mb-3">
                            <label for="token" class="form-label">
                                Token Pemilih
                            </label>

                            <input
                                type="text"
                                name="token"
                                id="token"
                                class="form-control"
                                placeholder="Masukkan token"
                                required
                                autocomplete="off"
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Validasi Token
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection