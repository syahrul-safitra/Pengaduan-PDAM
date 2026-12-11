@props(['title' => null])
<!DOCTYPE html>
<html lang="id" data-theme="pdam">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}Pengaduan Pelanggan PDAM Desa Pulau Aro</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body {{ $attributes->merge(['class' => 'min-h-screen bg-base-200 font-sans text-base-content antialiased']) }}>
    {{ $slot }}
</body>
</html>
