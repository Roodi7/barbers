<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'صالون الحلاقة') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        h1,h2,h3,h4,h5,h6,p,a { font-family: 'Cairo', sans-serif !important; }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-slate-50 to-slate-100">
    @include('layouts.navigation')
    
    @if (isset($header))
    <header class="bg-white/80 backdrop-blur-sm border-b border-slate-200 lg:px-8 px-4 py-6">
        {{ $header }}
    </header>
    @endif

    <div class="lg:px-8 px-4 py-6">
        {{ $slot }}
    </div>
</body>
</html>