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

            <!-- Menu khusus untuk Admin -->
            @if(auth()->user()->role == 'admin')
                <li class="nav-item">
                  <a class="nav-link collapsed" href="fasilitas">
                      <i class="bi bi-house-fill"></i>
                      <span>Gedung dan Ruangan</span>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link collapsed" href="{{ route('pengajuan.index') }}">
                      <i class="bi bi-card-list"></i>
                      <span>Daftar Ajuan</span>
                  </a>
                </li>
              
                <li class="nav-item">
                  <a class="nav-link collapsed" href="CPeminjaman">
                      <i class="bi bi-ui-checks"></i>
                      <span>Catatan Peminjaman</span>
                  </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" href="users">
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Pengguna</span>
                    </a>
                </li>

            @endif
    
        </ul>
    </aside>
      <!-- ======= Main ======= -->
      <main id="main" class="main">
        <div class="pagetitle">
            <h1>Catatan Peminjaman</h1>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Daftar Catatan Peminjaman</h5>
    
                            <!-- Tombol Cetak -->
                            <div class="mb-3">
                                <button class="btn btn-primary" onclick="printTable()">
                                    <i class="bi bi-printer"></i> Cetak Data
                                </button>
                            </div>
    
                            <!-- Table -->
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Fasilitas</th>
                                        <th>Nama Peminjam</th>
                                        <th>Asal Instansi</th>
                                        <th>Tanggal Peminjaman</th>
                                        <th>Tanggal Pengembalian</th>
                                        <th>Status Peminjaman</th>
                                        <th>Surat Terlampir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cpeminjaman as $peminjaman)
                                    <tr>
                                        <td>{{ $peminjaman->id }}</td>
                                        <td>{{ $peminjaman->fasilitas->name }}</td>
                                        <td>{{ $peminjaman->user->name }}</td>
                                        <td>{{ $peminjaman->user->asal_instansi }}</td>
                                        <td>{{ $peminjaman->borrow_date }}</td>
                                        <td>{{ $peminjaman->return_date ?? 'Tidak Disetujui' }}</td>
                                        <td>
                                            @if ($peminjaman->s_peminjaman == 'digunakan')
                                                <span class="badge bg-warning">Dipinjam</span>
                                            @elseif ($peminjaman->s_peminjaman == 'selesai')
                                                <span class="badge bg-success">selesai</span>
                                            @else
                                                <span class="badge bg-danger">{{ ucfirst($peminjaman->s_peminjaman) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($peminjaman->keperluan)
                                                <a href="{{ asset('storage/' . $peminjaman->keperluan) }}" target="_blank" class="btn btn-info btn-sm">
                                                    <i class="bi bi-file-earmark-pdf"></i> Lihat Surat
                                                </a>
                                            @else
                                                <span class="text-muted">Tidak Ada File</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- End Table -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
      <!-- Footer -->
      <footer id="footer" class="footer">
        <div class="copyright">
          &copy; Copyright <strong><span>Projek PPL 2024</span></strong>. All Rights Reserved
        </div>
        <div class="credits">
          Sistem Informasi Peminjaman Gedung dan Ruangan Universitas Bengkulu</a>
        </div>
      </footer><!-- End Footer -->

      <!-- JavaScript -->
      <script>
          function printTable() {
              var printContents = document.querySelector('.table').outerHTML;
              var originalContents = document.body.innerHTML;

              document.body.innerHTML = `
                  <html>
                  <head>
                      <title>Cetak Data</title>
                      <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
                  </head>
                  <body>
                      <h3 class="text-center">Daftar Catatan Peminjaman</h3>
                      ${printContents}
                  </body>
                  </html>
              `;
              window.print();
              document.body.innerHTML = originalContents;
              location.reload();
          }
      </script>

      <!-- Vendor JS Files -->
      <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        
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
