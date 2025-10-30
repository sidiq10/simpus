<!DOCTYPE html> 
<html lang="en"> 
    <head> <meta charset="utf-8"> 
    <title>DASHBOARD SIMPUS | {{ $title ?? 'Dashboard' }}</title> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
<link href="{{ asset('dashboard/img/favicon.ico') }}" rel="icon">

<!-- Google Fonts & Icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Libraries & CSS -->
<link href="{{ asset('dashboard/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
<link href="{{ asset('dashboard/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />
<link href="{{ asset('dashboard/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('dashboard/css/style.css') }}" rel="stylesheet">
</head> <body> <div class="container-fluid position-relative bg-white d-flex p-0">

    <!-- Spinner -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar pe-4 pb-3">
        <nav class="navbar bg-light navbar-light">
            <a href="#" class="navbar-brand mx-4 mb-3">
                <h3 class="text-primary">SIMPUS</h3>
            </a>

            <div class="navbar-nav w-100">

                <!-- MENU ADMIN -->
                @if(Auth::check() && Auth::user()->role == 'Admin')
                    <a href="{{ url('/admin') }}" class="nav-item nav-link {{ ($title ?? '') == 'Beranda' ? 'active' : '' }}"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="{{ url('/admin/datacreate') }}" class="nav-item nav-link"><i class="fa fa-table me-2"></i>Tambah Data Pasien</a>
                    <a href="{{ url('/admin/laporan') }}" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>Laporan</a>
                    <a href="{{ url('/admin/poli') }}" class="nav-item nav-link"><i class="fa fa-th me-2"></i>Pelayanan Poli</a>
                    <a href="{{ url('/admin/user') }}" class="nav-item nav-link"><i class="fa fa-user me-2"></i>Daftar Pengguna</a>
                @endif

                <!-- MENU DOKTER -->
                @if(Auth::check() && Auth::user()->role == 'Dokter')
                    <a href="{{ url('/dokter') }}" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="{{ url('/dokter/rekam-medis') }}" class="nav-item nav-link"><i class="fa fa-notes-medical me-2"></i>Rekam Medis</a>
                    <a href="{{ url('/dokter/riwayat') }}" class="nav-item nav-link"><i class="fa fa-history me-2"></i>Riwayat Pasien</a>
                @endif

                <!-- MENU PETUGAS LAB -->
                @if(Auth::check() && Auth::user()->role == 'Petugas Lab')
                    <a href="{{ url('/lab') }}" class="nav-item nav-link"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="{{ url('/lab/pemeriksaan') }}" class="nav-item nav-link"><i class="fa fa-vials me-2"></i>Data Pemeriksaan</a>
                    <a href="{{ url('/lab/hasil') }}" class="nav-item nav-link"><i class="fa fa-file-medical me-2"></i>Hasil Lab</a>
                @endif

            </div>
        </nav>
    </div>

    <!-- Content -->
    <div class="content">
        <!-- Navbar -->
        <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
            <a href="#" class="sidebar-toggler flex-shrink-0">
                <i class="fa fa-bars"></i>
            </a>

            <div class="navbar-nav align-items-center ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <img class="rounded-circle me-lg-2" src="{{ asset('dashboard/img/user.png') }}" alt="User" style="width: 40px; height: 40px;">
                        <span class="d-none d-lg-inline-flex">Hi, {{ Auth::user()->name ?? 'User' }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="dropdown-item">Logout</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="container-fluid pt-4 px-4">
            @yield('post')
        </div>

        <!-- Footer -->
        <div class="container-fluid pt-4 px-4">
            <div class="bg-light rounded-top p-4 text-center">
                &copy; SIMPUS - All Rights Reserved | Designed By <a href="#">M. Yasin Assidiq</a>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dashboard/lib/chart/chart.min.js') }}"></script>
<script src="{{ asset('dashboard/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('dashboard/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('dashboard/lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('dashboard/lib/tempusdominus/js/moment.min.js') }}"></script>
<script src="{{ asset('dashboard/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('dashboard/js/main.js') }}"></script>

</body> </html>