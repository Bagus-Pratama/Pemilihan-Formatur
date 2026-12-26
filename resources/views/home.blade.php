@extends('layouts.app')

@section('content')
<section class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Daftar Formatur</h2>
        <p class="text-muted">Kenali para formatur kami.</p>
    </div>

    <div class="row g-3">

        @forelse ($formaturs as $formatur)

            <div class="col-auto">
                <article class="card shadow-sm" style="width: 180px;">

                    <div class="text-center p-2">
                        <img
                            src="{{ asset('storage/' . $formatur->image) }}"
                            alt="Foto {{ $formatur->nama }}"
                            style="width: 100px; height: 110px; object-fit: contain;"
                        >
                    </div>

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            {{ $formatur->nama }}
                        </h5>

                        <p class="card-text text-muted mb-1">
                            Nomor: {{ $formatur->nomor }}
                        </p>

                        <p class="card-text text-muted mb-0">
                            KTNA: {{ $formatur->nomor_ktna }}
                        </p>
                    </div>

                </article>
            </div>

        @empty

            <div class="col-12">
                <p class="text-muted">Belum ada data formatur.</p>
            </div>

        @endforelse

    </div>

</section>
@endsection