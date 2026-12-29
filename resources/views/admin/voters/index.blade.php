
@extends('admin.layouts.app')

@section('title', 'Generator Token')

@section('content')

{{-- Header --}}
<div class="mb-4">
    <a href="{{ route('home.admin') }}"
       class="text-decoration-none text-muted">
        &larr; Kembali ke Dashboard
    </a>

    <h2 class="fw-bold mt-3 mb-1">Generator Token</h2>
    <p class="text-muted mb-0">
        Kelola token akses untuk peserta pemilihan.
    </p>
</div>

{{-- Notifikasi --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Informasi Kuota --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total Kuota</p>
                <h3 class="fw-bold mb-0">{{ $total }}</h3>
                <small class="text-muted">Maksimal peserta pemilihan</small>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Sisa Kuota</p>
                <h3 class="fw-bold mb-0">{{ $remaining }}</h3>
                <small class="text-muted">Token yang masih dapat dibuat</small>
            </div>
        </div>
    </div>
</div>

{{-- Pengelolaan Token --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-semibold mb-0">Pengelolaan Token</h5>
    </div>

    <div class="card-body p-4">
        <div class="row g-4">

            {{-- Export --}}
            <div class="col-md-6">
                <h6 class="fw-semibold">Export Token</h6>

                <p class="text-muted small">
                    Unduh seluruh token beserta status penggunaannya
                    dalam format Excel.
                </p>

                <a href="{{ route('voters.export') }}"
                   class="btn btn-success">
                    Export Excel
                </a>
            </div>

            {{-- Reset --}}
            <div class="col-md-6">
                <h6 class="fw-semibold text-warning">
                    Reset Kuota Token
                </h6>

                <p class="text-muted small">
                    Menghapus seluruh token, baik yang sudah digunakan
                    maupun belum. Hasil voting tidak terpengaruh.
                </p>

                <form action="{{ route('admin.reset.tokens') }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus seluruh token?')">
                    @csrf

                    <button type="submit" class="btn btn-warning">
                        Reset Kuota Token
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

{{-- Form Generator --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-semibold mb-0">Buat Token Baru</h5>
    </div>

    <div class="card-body p-4">

        @if ($errors->has('amount'))
            <div class="alert alert-danger">
                {{ $errors->first('amount') }}
            </div>
        @endif

        <form action="{{ route('voters.generate') }}" method="POST">
            @csrf

            <div class="row align-items-end">
                <div class="col-md-8 mb-3 mb-md-0">
                    <label for="amount" class="form-label fw-semibold">
                        Jumlah Token
                    </label>

                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        class="form-control @error('amount') is-invalid @enderror"
                        min="1"
                        max="{{ $remaining }}"
                        value="{{ old('amount', 1) }}"
                        placeholder="Masukkan jumlah token"
                        {{ $remaining <= 0 ? 'disabled' : '' }}
                        required
                    >

                    @error('amount')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        Maksimal {{ $remaining }} token dapat dibuat.
                    </div>
                </div>

                <div class="col-md-4">
                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                        {{ $remaining <= 0 ? 'disabled' : '' }}>
                        Generate Token
                    </button>
                </div>
            </div>
        </form>

        @if ($remaining <= 0)
            <div class="alert alert-warning mt-3 mb-0">
                Kuota token sudah mencapai batas maksimum.
            </div>
        @endif

    </div>
</div>

{{-- Daftar Token --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-semibold mb-0">Daftar Token</h5>

        <span class="badge bg-primary">
            {{ $voters->count() }} Token
        </span>
    </div>

    <div class="card-body p-4">

        <p class="text-muted small">
            Seluruh token yang telah dibuat akan ditampilkan di sini.
        </p>

        @if ($voters->isEmpty())

            <div class="text-center py-4">
                <p class="text-muted mb-0">
                    Belum ada token yang dibuat.
                </p>
            </div>

        @else

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">No.</th>
                            <th>Kode Token</th>
                            <th style="width: 180px;">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($voters as $voter)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <code class="fs-5 fw-bold text-dark">
                                        {{ $voter['token'] ?? 'Tidak tersedia' }}
                                    </code>
                                </td>

                                <td>
                                    @if ($voter['is_used'])
                                        <span class="badge bg-secondary">
                                            Sudah Digunakan
                                        </span>
                                    @elseif ($voter['is_claimed'])
                                        <span class="badge bg-warning text-dark">
                                            Sedang Digunakan
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Belum Digunakan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @endif

    </div>
</div>

@endsection