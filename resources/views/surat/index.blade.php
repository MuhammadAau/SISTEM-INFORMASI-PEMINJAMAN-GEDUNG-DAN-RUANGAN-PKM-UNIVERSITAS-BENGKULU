<x-app-layout>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta content="width=device-width, initial-scale=1.0" name="viewport">
      <title>Projek PPL</title>
      <meta content="" name="description">
      <meta content="" name="keywords">
      <!-- Favicons -->
      <link href="assets/img/favicon.png" rel="icon">
      <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
      <!-- Google Fonts -->
      <link href="https://fonts.gstatic.com" rel="preconnect">
      <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i" rel="stylesheet">
      <!-- Vendor CSS Files -->
      <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
      <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
      <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
      <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
      <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
      <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
      <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">
      <!-- Template Main CSS File -->
      <link href="assets/css/style.css" rel="stylesheet">
    </head>
    <body>
      <!-- ======= Header ======= -->
      <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-between">
          <a href="index.html" class="logo d-flex align-items-center">
            <img src="assets/img/Roomify.png" alt="">
            <span class="d-none d-lg-block">Roomify</span>
          </a>
          <i class="bi bi-list toggle-sidebar-btn"></i>
        </div>
        <nav class="header-nav ms-auto">
          <ul class="d-flex align-items-center">
            <li class="nav-item d-block d-lg-none">
              <a class="nav-link nav-icon search-bar-toggle " href="#">
                <i class="bi bi-search"></i>
              </a>
            </li>
            <li class="nav-item dropdown pe-3">
              <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                      <i class="bi bi-box-arrow-right"></i>
                      <span>Sign Out</span>
                    </a>
                  </li>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                  </form>
              </ul>
            </li>
          </ul>
        </nav>
      </header>
      <!-- ======= Sidebar ======= -->
      <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link " href="dashboard">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <!-- Menu khusus untuk User -->
            @if(auth()->user()->role == 'user')
            <li class="nav-item">
              <a class="nav-link collapsed" href="rooms">
                  <i class="bi bi-house"></i>
                  <span>Gedung dan Ruangan</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link collapsed" href="{{ route('ppeminjman.index') }}">
                  <i class="bi bi-upload"></i>
                  <span>Pengajuan Peminjaman</span>
              </a>
            </li>          
            <li class="nav-item">
              <a class="nav-link collapsed" href="{{ route('pengembalian.index') }}">
                  <i class="bi bi-upload"></i>
                  <span>Pengajuan Pengembalian</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link collapsed" href="{{ route('hpeminjam.index') }}">
                  <i class="bi bi-folder2"></i>
                  <span>History Peminjaman</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link collapsed" href="{{ route('surat.index') }}">
                  <i class="bi bi-folder2"></i>
                  <span>template surat</span>
              </a>
            </li>         
            @endif
        </ul>
    </aside>
    <!-- ======= Main ======= -->
    <main id="main" class="main">
      <div class="pagetitle">
          <h1>Template Surat</h1>
      </div>
      <div class="container mt-5">
          <form action="generate-letter.php" method="post" enctype="multipart/form-data">
              <div class="form-group">
                  <img src="assets/img/kepala.png" alt="Contoh Logo" style="width: 1221px; height: 432px;"><br>
                  <label for="logo">Tambahkan Logo:</label>
                  <input type="file" class="form-control-file" id="logo" name="logo" accept="image/*" required>
              </div><br>
              <div class="form-group">
                <label for="instansi">Instansi Yang Mengadakan Kegiatan:</label>
                <input type="text" class="form-control" id="instansi" name="instansi" required>
            </div>
              <div class="form-group">
                  <label for="title">Nomor Surat:</label>
                  <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" required>
              </div><br>
              <div class="form-group">
                  <img src="assets/img/body.png" alt="Contoh Nama Kegiatan" style="width: 1216px; height: 536;"><br>
                  <label for="borrower_name">Nama Kegiatan:</label>
                  <input type="text" class="form-control" id="borrower_name" name="borrower_name" required>
              </div>
              <div class="form-group">
                  <label for="tema">Tema Kegiatan:</label>
                  <input type="text" class="form-control" id="tema" name="tema" required>
              </div>
              <div class="form-group">
                  <label for="reservation_date">Hari, Tanggal Peminjaman:</label>
                  <input type="date" class="form-control" id="reservation_date" name="reservation_date" required>
              </div>
              <div class="form-group">
                  <label for="reservation_time">Pukul:</label>
                  <input type="time" class="form-control" id="reservation_time" name="reservation_time" required>
              </div>
              <div class="form-group">
                  <label for="facilities">Fasilitas Yang Ingin Dipinjam:</label>
                  <input type="text" class="form-control" id="facilities" name="facilities" required>
              </div><br>

              <div class="form-group">
                  <img src="assets/img/tail.png" alt="Contoh Nama Ketua Umum" style="width: 1219px; height: 491;"><br>
                  <label for="committee_name">Nama Ketua Umum:</label>
                  <input type="text" class="form-control" id="committee_name" name="committee_name" required>
              </div>
              <div class="form-group">
                  <label for="nip_committee">NIP/NPM Ketua Umum:</label>
                  <input type="text" class="form-control" id="nip_committee" name="nip_committee">
              </div>
              <div class="form-group">
                  <label for="jabatan_committee">Jabatan Ketua Umum:</label>
                  <input type="text" class="form-control" id="jabatan_committee" name="jabatan_committee" required>
              </div>
              <div class="form-group">
                  <label for="name_ketupat">Nama Ketua Panitia:</label>
                  <input type="text" class="form-control" id="name_ketupat" name="name_ketupat" required>
              </div>
              <div class="form-group">
                  <label for="nip_ketupat">NIP/NPM Ketua Panitia:</label>
                  <input type="text" class="form-control" id="nip_ketupat" name="nip_ketupat" required>
              </div>
              <div class="form-group">
                  <label for="jabatan_ketupat">Jabatan Ketua Panitia:</label>
                  <input type="text" class="form-control" id="jabatan_ketupat" name="jabatan_ketupat" required>
              </div>
              <button type="submit" class="btn btn-primary mt-3">Generate Letter</button>
          </form>
      </div>
  </main>
  
    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
      <div class="copyright">
        &copy; Copyright <strong><span>Projek PPL 2024</span></strong>. All Rights Reserved
      </div>
      <div class="credits">
        Sistem Informasi Peminjaman Gedung dan Ruangan Universitas Bengkulu
      </div>
    </footer>
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
    <!-- Vendor JS Files -->
    <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/chart.js/chart.umd.js"></script>
    <script src="assets/vendor/echarts/echarts.min.js"></script>
    <script src="assets/vendor/quill/quill.js"></script>
    <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>
    </body>
    </html>
</x-app-layout>
