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
                        <div class="card candidate-card h-100" data-id="{{ $formatur->id }}">

                            <div class="card-body text-center">

                                @if ($formatur->image)
                                    <img src="{{ asset('storage/' . $formatur->image) }}"
                                        class="candidate-image rounded mb-3" alt="{{ $formatur->nama }}">
                                @else
                                    <div class="candidate-image-placeholder mb-3">
                                        Tidak ada foto
                                    </div>
                                @endif

                                <h5 class="fw-bold mb-2">
                                    {{ $formatur->nama }}
                                </h5>

                                <span class="badge bg-light text-dark mb-2">
                                    Nomor {{ $formatur->nomor }}
                                </span>

                                <p class="text-muted mb-2">
                                    KTNA: {{ $formatur->nomor_ktna }}
                                </p>

                                <div class="selected-indicator">
                                    <span class="badge bg-primary">
                                        ✓ Terpilih
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="selected-inputs"></div>

            <div class="text-center mt-4">
                <button type="submit" id="submit-button" class="btn btn-primary d-none">
                    Submit Pilihan
                </button>
            </div>
        </form>

    </div>

    <style>
        .candidate-card {
            border: 2px solid #dee2e6;
            border-radius: 12px;
            background-color: #fff;
            cursor: pointer;
            transition: all 0.2s ease;
            overflow: hidden;
        }

        .candidate-card:hover {
            border-color: #078B4B;
            background-color: #F6FAF6;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(7, 139, 75, 0.10);
        }

        .candidate-card .card-body {
            padding: 24px 18px;
        }

        .candidate-image {
            width: 120px;
            height: 150px;
            object-fit: cover;
            object-position: center;
            border-radius: 8px;
        }

        .candidate-image-placeholder {
            width: 120px;
            height: 150px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
            color: #64748b;
            border-radius: 8px;
        }

        /* Ketika kandidat dipilih */
        .candidate-card.selected {
            border: 2px solid #078B4B;
            background-color: #EDF7F0;
            box-shadow: 0 0 0 3px rgba(7, 139, 75, 0.12);
        }

        /* Kandidat yang tidak bisa dipilih lagi */
        .candidate-card.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .candidate-card.disabled:hover {
            border-color: #dee2e6;
            background-color: #fff;
        }

        /* Indikator pilihan */
        .selected-indicator {
            display: none;
        }

        .candidate-card.selected .selected-indicator {
            display: block;
        }

        .candidate-card .selected-indicator .badge {
            background-color: #078B4B !important;
            color: #FFFFFF;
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
