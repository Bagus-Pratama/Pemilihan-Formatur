<h2>Edit Formatur</h2>

<form action="{{ route('formatur.update', $formatur->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Nomor</label>
    <input type="number" name="nomor" value="{{ old('nomor', $formatur->nomor) }}">
    @error('nomor') <p>{{ $message }}</p> @enderror

    <br>

    <label>Nama</label>
    <input type="text" name="nama" value="{{ old('nama', $formatur->nama) }}">
    @error('nama') <p>{{ $message }}</p> @enderror

    <br>

    <label>Nomor KTNA</label>
    <input type="number" name="nomor_ktna" value="{{ old('nomor_ktna', $formatur->nomor_ktna) }}">
    @error('nomor_ktna') <p>{{ $message }}</p> @enderror

    <br>

    <label>Image</label>
    <input type="file" name="image" value="{{ old('image', $formatur->image) }}">
    @error('image') <p>{{ $message }}</p> @enderror

    <br>

    <button type="submit">Update</button>
</form>

<a href="{{ route('formatur.index') }}">Kembali</a>