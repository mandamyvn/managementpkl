<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AdminLTE in Laravel</title>
    <!-- Load CSS dari folder public/adminlte -->
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>
<body class="hold-transition sidebar-mini">
    <!-- Konten AdminLTE -->
    <div class="wrapper">
        @include('adminlte.layouts.navbar')  <!-- Contoh partial -->
        @include('adminlte.layouts.sidebar')
        <div class="content-wrapper">
            <section class="content">
                <div class="container-fluid">
                    <h1>Halaman Admin</h1>
                    <!-- Konten Anda di sini -->
                </div>
            </section>
        </div>
    </div>

    <!-- Load JS dari folder public/adminlte -->
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>