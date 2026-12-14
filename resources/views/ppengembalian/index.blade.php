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
      <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    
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
        </div><!-- End Logo -->
    
        <nav class="header-nav ms-auto">
          <ul class="d-flex align-items-center">
    
            <li class="nav-item d-block d-lg-none">
              <a class="nav-link nav-icon search-bar-toggle " href="#">
                <i class="bi bi-search"></i>
              </a>
            </li><!-- End Search Icon-->
  
            <li class="nav-item dropdown pe-3">
      
              <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
              </a><!-- End Profile Iamge Icon -->
    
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
    
              </ul><!-- End Profile Dropdown Items -->
            </li><!-- End Profile Nav -->
          </ul>
        </nav><!-- End Icons Navigation -->
    
      </header><!-- End Header -->
    
        <!-- ======= Sidebar ======= -->
        <aside id="sidebar" class="sidebar">
          <ul class="sidebar-nav" id="sidebar-nav">
      
              <!-- Menu Umum yang bisa diakses oleh Admin dan User -->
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
            @endif    
          </ul>
      </aside>
    
      <main id="main" class="main">
        <div class="pagetitle">
            <h1>Daftar Peminjaman</h1>
        </div>
    
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
    
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Daftar Peminjaman</h5>
    
                            <!-- Tabel Daftar Peminjaman -->
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Fasilitas</th>
                                        <th>Nama Peminjam</th>
                                        <th>Asal Instansi</th>
                                        <th>Tanggal Peminjaman</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjaman as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->fasilitas->name }}</td>
                                        <td>{{ $item->user->name }}</td>
                                        <td>{{ $item->user->asal_instansi }}</td>
                                        <td>{{ $item->borrow_date }}</td>
                                        <td>{{ ucfirst($item->s_peminjaman) }}</td>
                                        <td>
                                            @if($item->s_peminjaman == 'digunakan')
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#pengembalianModal" 
                                                data-id="{{ $item->id }}" 
                                                data-nama-fasilitas="{{ $item->fasilitas->name }}">
                                                Ajukan Pengembalian
                                            </button>
                                            @else
                                            <button class="btn btn-secondary btn-sm" disabled>Pengembalian Tidak Tersedia</button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
    
                        </div>
                    </div>
    
                </div>
            </div>
        </section>
    
        <!-- Modal Pengembalian -->
        <div class="modal fade" id="pengembalianModal" tabindex="-1" aria-labelledby="pengembalianModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('pengembalian.store') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="pengembalianModalLabel">Form Pengembalian</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="peminjaman_id" id="peminjamanId">
    
                            <div class="mb-3">
                                <label for="namaFasilitas" class="form-label">Nama Fasilitas</label>
                                <input type="text" id="namaFasilitas" class="form-control" readonly>
                            </div>
    
                            <div class="mb-3">
                              <label for="tanggalPengembalian" class="form-label">Tanggal Pengembalian</label>
                              <input type="date" class="form-control" id="tanggalPengembalian" name="tanggal_pengembalian" required>
                          </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Ajukan Pengembalian</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pengembalianModal = document.getElementById('pengembalianModal');
            pengembalianModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const namaFasilitas = button.getAttribute('data-nama-fasilitas');
    
                document.getElementById('peminjamanId').value = id;
                document.getElementById('namaFasilitas').value = namaFasilitas;
            });
        });
    </script>
    <script>
      document.addEventListener('DOMContentLoaded', (event) => {
          const today = new Date().toISOString().split('T')[0];
          document.getElementById('tanggalPengembalian').value = today;
      });
    </script>
    
    
    
      

      <!-- Footer -->
      <footer id="footer" class="footer">
        <div class="copyright">
          &copy; Copyright <strong><span>Projek PPL 2024</span></strong>. All Rights Reserved
        </div>
        <div class="credits">
          Sistem Informasi Peminjaman Gedung dan Ruangan Universitas Bengkulu</a>
        </div>
      </footer><!-- End Footer -->
    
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