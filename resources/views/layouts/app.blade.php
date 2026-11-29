<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIMARSIP')</title>

    <!-- Favicon SIMARSIP -->
<!-- Favicon SIMARSIP -->
<link rel="icon" type="image/png" href="{{ asset('images/logo-simarsip.png') }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @yield('content')
</body>
</html>