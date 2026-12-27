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

                        <label class="form-label">Masukkan Token Pemilihan</label>

                        <div class="d-flex gap-2 justify-content-center mb-3">
                            @for ($i = 0; $i < 6; $i++)
                                <input
                                    type="text"
                                    class="form-control text-center token-box"
                                    maxlength="1"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    required
                                >
                            @endfor
                        </div>

                        <input type="hidden" name="token" id="token">

                        <button type="submit" class="btn btn-primary w-100">
                            Masuk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

const boxes = document.querySelectorAll('.token-box');
const tokenInput = document.querySelector('#token');

boxes.forEach((box, index) => {
    box.addEventListener('input', () => {
        box.value = box.value.replace(/\D/g, '').slice(0, 1);

        if (box.value && index < 5) {
            boxes[index + 1].focus();
        }

        updateToken();
    });

    box.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !box.value && index > 0) {
            boxes[index - 1].focus();
        }
    });
});

function updateToken() {
    tokenInput.value = Array.from(boxes)
        .map(box => box.value)
        .join('');
}

</script>
@endsection