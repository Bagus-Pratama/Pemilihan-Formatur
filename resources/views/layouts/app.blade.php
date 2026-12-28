<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="@yield('description', 'Sistem Manajemen Formatur')">

    <title>@yield('title', 'Formatur Management') | Admin</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
</head>

<body>
    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer>
    </footer>

    @stack('scripts')
</body>
</html>