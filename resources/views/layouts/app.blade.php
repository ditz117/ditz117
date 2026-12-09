<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO Meta --}}
    <title>@yield('title', 'Aditya Pratama — Web Developer')</title>
    <meta name="description" content="@yield('meta_description', 'Portfolio Aditya Pratama, Web Developer dan mahasiswa Teknik Informatika Universitas Muhammadiyah Riau dengan pengalaman lebih dari 2 tahun dalam pengembangan website dan sistem berbasis web.')">
    <meta name="keywords" content="Aditya Pratama, Web Developer, Laravel, PHP, Teknik Informatika, UMRI, Portfolio">
    <meta name="author" content="Aditya Pratama">
    <meta name="robots" content="index, follow">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="Aditya Pratama — Web Developer">
    <meta property="og:description" content="Portfolio Aditya Pratama, Web Developer dan mahasiswa Teknik Informatika Universitas Muhammadiyah Riau.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('assets/images/profile.png') }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Aditya Pratama — Web Developer">
    <meta name="twitter:description" content="Portfolio Aditya Pratama, Web Developer dengan pengalaman 2+ tahun.">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- Preconnect Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Portfolio CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/portfolio.css') }}">

    @yield('head')
</head>
<body>

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Main content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- Portfolio JS --}}
    <script src="{{ asset('assets/js/portfolio.js') }}"></script>

    @yield('scripts')
</body>
</html>
