<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>

<a href="{{ route('formatur.index') }}">Lihat daftar formatur</a>


<a href="{{ route('voters.index') }}">Generate token</a>