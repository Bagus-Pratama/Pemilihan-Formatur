<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="@yield('description', 'Sistem Manajemen Formatur')">

    <title>@yield('title', 'Formatur Management') | Admin</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">


<style>
    :root {
        --brand-green: #078B4B;
        --brand-green-dark: #075E37;
        --brand-yellow: #DDB52B;
        --page-background: #F6FAF6;
    }

    body {
        background-color: var(--page-background);
        position: relative;
        isolation: isolate;
        min-height: 100vh;
    }

    /* Watermark logo */
    body::before {
        content: "";
        position: fixed;
        inset: 0;
        z-index: -1;
        pointer-events: none;

        background-image: url("/images/Logo_Nasyiatul_Aisyiyah-transparan.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: 280px auto;

        opacity: 0.07;
    }

    /* Warna tombol utama */
    .btn-primary {
        background-color: var(--brand-green);
        border-color: var(--brand-green);
    }

    .btn-primary:hover,
    .btn-primary:focus {
        background-color: var(--brand-green-dark);
        border-color: var(--brand-green-dark);
    }

    /* Focus input */
    .form-control:focus {
        border-color: var(--brand-green);
        box-shadow: 0 0 0 0.2rem rgba(7, 139, 75, 0.15);
    }
</style>

</head>

<body>
    <main style="position: relative; z-index: 1;">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer>
    </footer>

    @stack('scripts')
</body>

</html>