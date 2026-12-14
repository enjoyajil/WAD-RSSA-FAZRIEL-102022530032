<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mr. Buas')</title>
    <link rel="stylesheet" href="{{ asset('assests/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assests/css/partner.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container nav-wrapper" style="padding:0;">
            <a href="{{ url('/') }}" class="brand-logo">Mr. Buas</a>
            <ul class="nav-menu">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ route('partners.public') }}">Mitra</a></li>
                <li><a href="{{ route('partners.index') }}">Kelola Mitra</a></li>
            </ul>
        </div>
    </header>

    <main class="partner-page">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    Terdapat kesalahan pada isian formulir. Silakan periksa kembali.
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>
