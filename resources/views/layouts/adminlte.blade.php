
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Dashboard') | Management PKL</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

  @stack('styles')


  <style>
   /* Buat ukuran sidebar besar default */
@media (min-width: 992px) {
    .main-sidebar {
        width: 250px;
    }

.nav-sidebar .nav-link.active {
    background-color: #a3e4d7 !important; /* mint lebih gelap */
    color: #333 !important;
}

.nav-sidebar .nav-link:hover {
    background-color: #e0f8f5 !important; /* mint lebih muda */
    color: #000 !important;
}



    .content-wrapper,
    .main-footer,
    .main-header {
        margin-left: 250px;
        transition: margin-left 0.3s ease-in-out;
    }

    body.sidebar-collapse .main-sidebar {
        margin-left: -300px;
    }

    body.sidebar-collapse .content-wrapper,
    body.sidebar-collapse .main-footer,
    body.sidebar-collapse .main-header {
        margin-left: 0;
    }
}

</style>

<style>
    .navbar-mint {
        background-color: #eff9f7ff !important;
    }
    .navbar-mint .nav-link,
    .navbar-mint .navbar-brand,
    .navbar-mint .dropdown-item {
        color: #004d40 !important;
    }
    .navbar-mint .nav-link:hover,
    .navbar-mint .dropdown-item:hover {
        color: #002f2f !important;
    }
</style>

<style>
    .card-light-mint {
        background-color: #f2f7f7ff;
        color: #333;
    }

    .badge-mint {
        background-color: #a3e4d7;
        color: #000;
    }

    .card-light-mint a {
         background-color: #a3e4d7;
        font-weight: bold;
    }

    .card-light-mint a:hover {
        text-decoration: underline;
    }

    .custom-mint-navbar {
      background-color: #ffffffff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .custom-mint-navbar .nav-link,
    .custom-mint-navbar .navbar-brand,
    .custom-mint-navbar .dropdown-item {
        color: #004d40 !important;
    }

    .custom-mint-navbar .nav-link:hover,
    .custom-mint-navbar .dropdown-item:hover {
        background-color: #a3e4d7;
        background-color: rgba(255,255,255,0.2);
    }
</style>


<!--footer -->
<style>
    .custom-footer {
        background-color: #f3f8f7ff !important;
        font-size: 1rem; /* lebih besar dari text-sm */
        border-top: 1px solid #c0e6de;
    }
</style>

<style>
  /* Putihkan background dashboard */
  .content-wrapper,
  .content,
  .main-footer,
  .main-header {
      background-color: #ffffff !important;
  }

  /* Hilangkan garis abu-abu default di header */
  .content-header {
      background-color: #ffffff !important;
      border-bottom: 1px solid #e0e0e0;
  }

  /* Supaya card lebih stand out di background putih */
  .card {
      border-radius: 10px;
      border: 1px solid #e0e0e0;
      background-color: #ffffff;
  }
</style>


<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteForms = document.querySelectorAll('.form-delete');

    deleteForms.forEach(form => {
        form.addEventListener('submit', function (event) {
            event.preventDefault(); // Stop submit dulu

            Swal.fire({
                title: 'Hapus data ini?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Submit form jika OK
                }
            });
        });
    });
});
</script>



</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

  {{-- Navbar --}}
  @include('layouts.navbar')

  {{-- Sidebar --}}
  @include('layouts.sidebar')

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    
    <!-- Page header -->
    <div class="content-header">
      <div class="container-fluid">
        @yield('content_header')
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </section>

  </div>

  <!-- Footer -->
  @include('layouts.footer')

</div>

<style>
    .gradient-info {
        background: linear-gradient(45deg, #17a2b8, #138496);
    }
    .gradient-success {
        background: linear-gradient(45deg, #28a745, #218838);
    }
    .gradient-dark {
        background: linear-gradient(45deg, #343a40, #23272b);
    }
    .gradient-warning {
        background: linear-gradient(45deg, #ffc107, #e0a800);
    }
    .gradient-secondary {
        background: linear-gradient(45deg, #6c757d, #5a6268);
    }
    .gradient-danger {
        background: linear-gradient(45deg, #dc3545, #c82333);
    }
    .gradient-primary {
        background: linear-gradient(45deg, #007bff, #0056b3);
    }
</style>



<!-- Scripts -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

@stack('scripts')

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '{{ session('error') }}',
});
</script>
@endif

</body>
</html>