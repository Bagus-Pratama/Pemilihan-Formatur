@extends('layouts.app')

@section('title', 'Pemilihan Formatur')

@section('content')
<div class="container py-5">

    <div class="text-center mb-4">
        <h3>Pemilihan Formatur</h3>
        <p class="text-muted">Pilih tepat 9 kandidat formatur.</p>

        <h5>
            Terpilih: <span id="selected-count">0</span> / 9
        </h5>
    </div>

    <form action="{{ route('vote.store') }}" method="POST" id="vote-form">
        @csrf

        <div class="row g-3">
            @foreach ($formaturs as $formatur)
                <div class="col-md-4 col-sm-6">
                    <div class="card candidate-card h-100"
                         data-id="{{ $formatur->id }}">

                        <div class="card-body text-center">

                            @if ($formatur->image)
                                <img
                                    src="{{ asset('storage/' . $formatur->image) }}"
                                    class="img-fluid rounded mb-3"
                                    style="height: 150px; object-fit: cover;"
                                    alt="{{ $formatur->nama }}"
                                >
                            @endif

                            <h5>{{ $formatur->nama }}</h5>
                            <p class="card-text">{{ $formatur->nomor }}</p>
                            <p class="card-text">{{ $formatur->nomor_ktna }}</p>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="selected-inputs"></div>

        <div class="text-center mt-4">
            <button type="submit"
                    id="submit-button"
                    class="btn btn-primary d-none">
                Submit Pilihan
            </button>
        </div>
    </form>

</div>

<style>
    .candidate-card {
        cursor: pointer;
        transition: 0.2s ease;
        border: 2px solid transparent;
    }

    .candidate-card.selected {
        border-color: var(--bs-primary);
        background-color: var(--bs-primary-bg-subtle);
    }

    .candidate-card.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
</style>

<script>
    const cards = document.querySelectorAll('.candidate-card');
    const counter = document.getElementById('selected-count');
    const submitButton = document.getElementById('submit-button');
    const selectedInputs = document.getElementById('selected-inputs');

    let selected = [];

    cards.forEach(card => {
        card.addEventListener('click', () => {
            const id = card.dataset.id;

            if (selected.includes(id)) {
                selected = selected.filter(item => item !== id);
                card.classList.remove('selected');
            } else {
                if (selected.length >= 9) return;

                selected.push(id);
                card.classList.add('selected');
            }

            updateDisplay();
        });
    });

    function updateDisplay() {
        counter.textContent = selected.length;

        cards.forEach(card => {
            const id = card.dataset.id;

            card.classList.toggle(
                'disabled',
                selected.length === 9 && !selected.includes(id)
            );
        });

        submitButton.classList.toggle(
            'd-none',
            selected.length !== 9
        );

        selectedInputs.innerHTML = '';

        selected.forEach(id => {
            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = 'formaturs[]';
            input.value = id;

            selectedInputs.appendChild(input);
        });
    }
</script>
@endsection