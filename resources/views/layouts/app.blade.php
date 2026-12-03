<!DOCTYPE html>
<html lang="id" dir="ltr" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | PT. Medina Aqsa Arthatama</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo/medina-logo.png') }}">

    @include('layouts.style')
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 font-body antialiased">
    <div class="min-h-screen flex bg-light-surface">
        @include('layouts.sidebar')

        <div class="flex-1 min-w-0 flex flex-col">
            @include('layouts.header')

            <main class="flex-1 p-gutter-lg flex flex-col gap-gutter-lg">
                @yield('content')
            </main>

            @include('layouts.footer')
        </div>
    </div>

    @include('layouts.alert')
    @include('layouts.script')
</body>
</html>
