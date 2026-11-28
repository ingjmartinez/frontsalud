<!doctype html>
<html lang="es" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.png') }}">
    @vite('resources/js/admin.js')
    <link rel="stylesheet" href="{{ asset('assets/css/frontsalud.css') }}?v={{ filemtime(public_path('assets/css/frontsalud.css')) }}">
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
