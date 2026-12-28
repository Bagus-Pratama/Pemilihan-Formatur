@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="mb-4">
            <h2 class="fw-bold mb-1">Dashboard Admin</h2>
            <p class="text-muted mb-0">
                Ringkasan hasil pemilihan formatur.
            </p>
        </div>

        {{-- Statistik --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Total Suara Masuk</p>

                        <h2 class="fw-bold mb-0">
                            {{ $totalVotes }}
                        </h2>

                        <small class="text-muted">
                            Suara yang berhasil disimpan
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Jumlah Kandidat</p>

                        <h2 class="fw-bold mb-0">
                            {{ $results->count() }}
                        </h2>

                        <small class="text-muted">
                            Kandidat formatur terdaftar
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Total Pilihan Tercatat</p>

                        <h2 class="fw-bold mb-0">
                            {{ $totalVotes * 9 }}
                        </h2>

                        <small class="text-muted">
                            Akumulasi pilihan seluruh pemilih
                        </small>
                    </div>
                </div>
            </div>

        </div>

        {{-- Tombol reset --}}
        <div class="card border-danger mt-4">
            <div class="card-body">
                <h5 class="card-title text-danger">
                    Reset Seluruh Pemilihan
                </h5>

                <p class="text-muted">
                    <strong>Peringatan:</strong>
                    Tindakan ini akan menghapus seluruh hasil voting,
                    data suara, dan seluruh token pemilih.
                    Data formatur tidak akan dihapus.
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                <form action="{{ route('admin.reset.election') }}" method="POST"
                    onsubmit="return confirm('Yakin ingin mereset seluruh data pemilihan?')">
                    @csrf

                    <button type="submit" class="btn btn-danger">
                        Reset Seluruh Pemilihan
                    </button>
                </form>
            </div>
        </div>


        {{-- Hasil Pemilihan --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-1">Hasil Pemilihan</h5>
                <small class="text-muted">
                    Perolehan suara setiap kandidat berdasarkan jumlah pemilih yang memilihnya.
                </small>
            </div>

            <div class="card-body">

                @if ($totalVotes > 0 && $results->isNotEmpty())

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th width="60">No.</th>
                                    <th>Kandidat</th>
                                    <th width="130">Jumlah Suara</th>
                                    <th width="280">Persentase Pemilih</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($results as $index => $result)
                                    @php
                                        $percentage = ($result->vote_details_count / $totalVotes) * 100;
                                    @endphp

                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $index + 1 }}
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center gap-3">

                                                @if ($result->image)
                                                    <img src="{{ asset('storage/' . $result->image) }}"
                                                        alt="{{ $result->nama }}" class="rounded"
                                                        style="width: 45px; height: 45px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                        style="width: 45px; height: 45px;">
                                                        <span class="text-muted">
                                                            <i class="bi bi-person"></i>
                                                        </span>
                                                    </div>
                                                @endif

                                                <div>
                                                    <div class="fw-semibold">
                                                        {{ $result->nama }}
                                                    </div>

                                                    <small class="text-muted">
                                                        Nomor {{ $result->nomor }}
                                                    </small>
                                                </div>

                                            </div>
                                        </td>

                                        <td>
                                            <span class="fw-bold">
                                                {{ $result->vote_details_count }}
                                            </span>
                                            <small class="text-muted">suara</small>
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">Pemilih</small>
                                                <small class="fw-semibold">
                                                    {{ number_format($percentage, 1) }}%
                                                </small>
                                            </div>

                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar" role="progressbar"
                                                    style="width: {{ min($percentage, 100) }}%;"
                                                    aria-valuenow="{{ $percentage }}" aria-valuemin="0"
                                                    aria-valuemax="100">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-clipboard-data fs-1 text-muted"></i>

                        <h5 class="mt-3">Belum Ada Suara Masuk</h5>

                        <p class="text-muted mb-0">
                            Hasil pemilihan akan muncul setelah pemilih mengirimkan suaranya.
                        </p>
                    </div>

                @endif

            </div>
        </div>

    </div>

@endsection
