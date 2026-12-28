
@extends('admin.layouts.app')

@section('title', 'Generator Token')

@section('content')

<div class="mb-4">
    <a href="{{ route('home.admin') }}"
       class="text-decoration-none text-muted">
        &larr; Kembali ke Dashboard
    </a>

    <h2 class="fw-bold mt-3 mb-1">Generator Token</h2>
    <p class="text-muted mb-0">
        Buat token akses untuk peserta pemilihan.
    </p>
</div>

{{-- Informasi kuota --}}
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

{{-- Form generator --}}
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

{{-- Token hasil generate --}}
@if (session('generated_tokens'))
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-semibold mb-0">Token Berhasil Dibuat</h5>
            <span class="badge bg-success">
                {{ count(session('generated_tokens')) }} Token
            </span>
        </div>

        <div class="card-body p-4">

            <div class="alert alert-warning">
                <strong>Perhatian!</strong>
                Simpan atau salin token berikut sekarang.
                Token asli tidak disimpan dalam database dan tidak dapat
                ditampilkan kembali setelah sesi ini berakhir.
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">No.</th>
                            <th>Kode Token</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach (session('generated_tokens') as $token)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <code class="fs-5 fw-bold text-dark">
                                        {{ $token }}
                                    </code>
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="copyToken('{{ $token }}', this)">
                                        Salin
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="button"
                    class="btn btn-outline-secondary"
                    onclick="copyAllTokens()">
                Salin Semua Token
            </button>

        </div>
    </div>
@endif

@endsection

@section('scripts')
<script>
    function copyToken(token, button) {
        navigator.clipboard.writeText(token).then(() => {
            const originalText = button.innerText;
            button.innerText = 'Tersalin!';
            button.classList.replace('btn-outline-primary', 'btn-success');

            setTimeout(() => {
                button.innerText = originalText;
                button.classList.replace('btn-success', 'btn-outline-primary');
            }, 1500);
        });
    }

    function copyAllTokens() {
        const tokens = @json(session('generated_tokens', []));
        navigator.clipboard.writeText(tokens.join('\n'));
    }
</script>
@endsection