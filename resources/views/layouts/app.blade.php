<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', config('app.name', 'Laravel'))</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

  <!-- AdminLTE -->
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

  @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  {{-- Navbar --}}
  @include('layouts.navbar')

  {{-- Main Sidebar Container --}}
  @include('layouts.sidebar')

  {{-- Content Wrapper --}}
  <div class="content-wrapper">
    
    {{-- Content Header --}}
    <div class="content-header">
      <div class="container-fluid">
        @yield('content_header')
      </div>
    </div>

    {{-- Main content --}}
    <section class="content">
      <div class="container-fluid">
        {{-- Blade Section --}}
        @yield('content')

        {{-- Blade Slot (optional) --}}
        {{ $slot ?? '' }}
      </div>
    </section>
  </div>

  {{-- Footer --}}
  @include('layouts.footer')

</div>

<!-- Scripts -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

@stack('scripts')
</body>
</html>
