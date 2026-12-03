<!DOCTYPE html>
<html lang="id" dir="ltr" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') | PT. Medina Aqsa Arthatama</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo/medina-logo.png') }}">

    @include('layouts.style')
    @stack('styles')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <main class="min-h-screen flex items-center justify-center p-gutter-lg">
        @yield('content')
    </main>

    @include('layouts.script')
</body>
</html>
