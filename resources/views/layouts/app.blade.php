<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>GudangLog | Manajemen Gudang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    @include('layouts.sidebar')

    <div class="content">

        <div class="header-wrapper">
            <div class="header">
                <i class="fas fa-chart-line"></i>
                Dashboard Monitoring
            </div>

            <div class="badge-date">
                {{ date('d M Y, H:i') }} WIB
            </div>
        </div>

        {{-- Isi halaman masuk ke sini --}}
        @yield('content')

    </div>

</body>
</html>