
@extends('admin.layouts.app')

@section('title', 'Daftar Formatur')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Daftar Formatur</h2>
        <p class="text-muted mb-0">Kelola seluruh data kandidat pemilihan.</p>
    </div>

    <a href="{{ route('formatur.create') }}" class="btn btn-primary">
        + Tambah Formatur
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-semibold mb-0">Data Kandidat</h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nomor</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Nomor KTNA</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($formaturs as $formatur)
                        <tr>
                            <td class="ps-4 fw-semibold">
                                {{ $formatur->nomor }}
                            </td>

                            <td>
                                <img src="{{ asset('storage/' . $formatur->image) }}"
                                     alt="Foto {{ $formatur->nama }}"
                                     class="rounded border"
                                     style="width: 55px; height: 65px; object-fit: cover;">
                            </td>

                            <td class="fw-semibold">
                                {{ $formatur->nama }}
                            </td>

                            <td>
                                {{ $formatur->nomor_ktna }}
                            </td>

                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('formatur.edit', $formatur->id) }}"
                                       class="btn btn-sm btn-outline-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('formatur.destroy', $formatur->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus formatur ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Belum ada data formatur.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-white text-muted">
        Total kandidat: {{ $formaturs->count() }}
    </div>
</div>

@endsection