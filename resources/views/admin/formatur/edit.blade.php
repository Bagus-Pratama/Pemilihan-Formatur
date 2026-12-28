
@extends('admin.layouts.app')

@section('title', 'Edit Formatur')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="mb-4">
            <a href="{{ route('formatur.index') }}" class="text-decoration-none text-muted">
                &larr; Kembali ke daftar formatur
            </a>
            <h2 class="fw-bold mt-3 mb-1">Edit Formatur</h2>
            <p class="text-muted">Perbarui informasi kandidat formatur.</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('formatur.update', $formatur->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Nomor Urut</label>
                            <input type="number" name="nomor"
                                class="form-control @error('nomor') is-invalid @enderror"
                                value="{{ old('nomor', $formatur->nomor) }}"
                                min="1" max="50" required>

                            @error('nomor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $formatur->nama) }}"
                                required>

                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor KTNA</label>
                        <input type="number" name="nomor_ktna"
                            class="form-control @error('nomor_ktna') is-invalid @enderror"
                            value="{{ old('nomor_ktna', $formatur->nomor_ktna) }}"
                            required>

                        @error('nomor_ktna')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Foto Kandidat</label>

                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $formatur->image) }}"
                                 alt="Foto {{ $formatur->nama }}"
                                 class="rounded border"
                                 style="width: 120px; height: 140px; object-fit: cover;">
                        </div>

                        <input type="file" name="image"
                            class="form-control @error('image') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp">

                        <div class="form-text">
                            Kosongkan jika tidak ingin mengganti foto.
                        </div>

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('formatur.index') }}"
                           class="btn btn-light border">Batal</a>

                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection