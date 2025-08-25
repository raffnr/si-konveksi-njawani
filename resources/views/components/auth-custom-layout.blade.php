<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Menambahkan font Inter ke body */
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="antialiased">
    <div class="flex min-h-screen bg-white">
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12">
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </div>

        <div class="hidden lg:flex w-1/2 items-center justify-center bg-gray-100 relative">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://pontianakinfo.disway.id/upload/cf6a6523c3bb73d64eadc46768be7044.jpg');">
                <div class="absolute inset-0 bg-gradient-to-r from-white to-transparent opacity-20"></div>
            </div>
        </div>
    </div>
</body>
</html>