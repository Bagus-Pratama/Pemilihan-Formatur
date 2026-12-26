<h2>Tambah Formatur</h2>

<form action="{{ route('formatur.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Nomor</label>
    <input type="number" name="nomor" value="{{ old('nomor') }}">
    @error('nomor') <p>{{ $message }}</p> @enderror

    <br>

    <label>Nama</label>
    <input type="text" name="nama" value="{{ old('nama') }}">
    @error('nama') <p>{{ $message }}</p> @enderror

    <br>

    <label>Nomor KTNA</label>
    <input type="number" name="nomor_ktna" value="{{ old('nomor_ktna') }}">
    @error('nomor_ktna') <p>{{ $message }}</p> @enderror

    <br>

    <label>Image</label>
    <input type="file" name="image" value="{{ old('image') }}">
    @error('image') <p>{{ $message }}</p> @enderror

    <br>

    <button type="submit">Simpan</button>
</form>

<a href="{{ route('formatur.index') }}">Kembali</a>