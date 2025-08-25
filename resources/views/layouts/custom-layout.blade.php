<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Jasa Konveksi' }}</title>

    @vite(['resources/css/produk.css', 'resources/js/produk.js'])

</head>
<body>

    @include('partials.custom-navbar')

    @yield('content')

</body>
</html>