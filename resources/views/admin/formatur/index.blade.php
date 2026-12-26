<h2>Data Formatur</h2>

<a href="{{ route('formatur.create') }}">Tambah Formatur</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Nomor</th>
            <th>Nama</th>
            <th>Nomor KTNA</th>
            <th>Image</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($formaturs as $formatur)
            <tr>
                <td>{{ $formatur->nomor }}</td>
                <td>{{ $formatur->nama }}</td>
                <td>{{ $formatur->nomor_ktna }}</td>
                <td><img src="{{ asset('storage/' . $formatur->image) }}" alt="Foto formatur" width="120px"></td></td>
                <td>
                    <a href="{{ route('formatur.edit', $formatur->id) }}">Edit</a>

                    <form action="{{ route('formatur.destroy', $formatur->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('home.admin') }}">Kembali ke dashboard</a>