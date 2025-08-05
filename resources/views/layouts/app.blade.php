<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title, OIL production')</title>

    @stack('style')
    <link rel="stylesheet" href="{{ asset('assets/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/header.css') }}">

</head>
<body>

    <div>
        <!-- Navbar -->
        @include('layouts.partials.navbar')

        <!-- Content -->
        <div style="padding: 20px;">
            @yield('content')
        </div>

        <!-- Footer -->
        @include('layouts.partials.footer')
    </div>

    @stack('script')

</body>
</html>


