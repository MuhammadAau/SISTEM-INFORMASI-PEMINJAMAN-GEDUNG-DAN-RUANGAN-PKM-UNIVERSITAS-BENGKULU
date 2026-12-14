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
            <h1>Daftar Fasilitas</h1>
        </div>
    
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
    
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Daftar Semua Fasilitas</h5>
    
                            <!-- Table with stripped rows -->
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Tipe</th>
                                        <th>Kapasitas</th>
                                        <th>Fasilitas</th>
                                        <th>Kondisi</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($fasilitas as $key => $item)
                                    <tr>
                                        <th scope="row">{{ $key + 1 }}</th>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->type }}</td>
                                        <td>{{ $item->capacity }}</td>
                                        <td>{{ implode(', ', json_decode($item->facilities)) }}</td>
                                        <td>{{ $item->condition }}</td>
                                        <td>{{ $item->status }}</td>
                                        <td>
                                          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#formPeminjamanModal" data-fasilitas="{{ $item->id }}">
                                              Ajukan Peminjaman
                                          </button>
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
    
        <!-- Modal for Peminjaman Form -->
        <div class="modal fade" id="formPeminjamanModal" tabindex="-1" aria-labelledby="formPeminjamanLabel" aria-hidden="true">
          <div class="modal-dialog">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="formPeminjamanLabel">Form Pengajuan Peminjaman</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form action="{{ route('ppeminjman.store') }}" method="POST" enctype="multipart/form-data">
                      @csrf
                      <div class="modal-body">
                          <!-- Tambahkan pesan sukses di sini -->
                          @if(session('success'))
                              <div class="alert alert-success">
                                  {{ session('success') }}
                              </div>
                          @endif
      
                          <!-- Form input lainnya -->
                          <div class="mb-3">
                              <label for="nama" class="form-label">Nama</label>
                              <input type="text" class="form-control" id="nama" name="nama" value="{{ auth()->user()->name }}" readonly>
                          </div>
                          <div class="mb-3">
                              <label for="email" class="form-label">Email</label>
                              <input type="email" class="form-control" id="email" name="email" value="{{ auth()->user()->email }}" readonly>
                          </div>
                          <div class="mb-3">
                              <label for="instansi" class="form-label">Asal Instansi</label>
                              <input type="text" class="form-control" id="asal_instansi" name="asal_instansi" value="{{ auth()->user()->asal_instansi }}" readonly>
                          </div>
                          <div class="mb-3">
                              <label for="tanggal" class="form-label">Tanggal Peminjaman</label>
                              <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required>
                              @error('tanggal')
                                  <div class="invalid-feedback">
                                      {{ $message }}
                                  </div>
                              @enderror
                          </div>
                          <div class="mb-3">
                              <label for="keperluan" class="form-label">Keperluan</label>
                              <input type="file" class="form-control" id="keperluan" name="keperluan" accept="application/pdf" required>
                          </div>
                          <input type="hidden" id="fasilitas_id" name="fasilitas_id">
                      </div>
                      <div class="modal-footer">
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" id="btnAjukan" class="btn btn-primary" disabled>Ajukan</button>
                      </div>                      
                  </form>
              </div>
          </div>
      </div>      
        <!-- End Modal -->
    
        <script>
            const modal = document.getElementById('formPeminjamanModal');
            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const fasilitasId = button.getAttribute('data-fasilitas');
                const inputFasilitasId = modal.querySelector('#fasilitas_id');
                inputFasilitasId.value = fasilitasId;
            });
        </script>
        <script>
          document.getElementById('tanggal').addEventListener('input', function () {
              const tanggal = this.value;
              const fasilitasId = document.getElementById('fasilitas_id').value;
              const btnAjukan = document.getElementById('btnAjukan');
      
              if (tanggal) {
                  // Mengirim permintaan untuk memeriksa ketersediaan tanggal
                  fetch(`/ppeminjman/cek-ketersediaan?tanggal=${tanggal}&fasilitas_id=${fasilitasId}`, {
                      method: 'GET',
                      headers: {
                          'X-Requested-With': 'XMLHttpRequest',
                      },
                  })
                  .then(response => response.json())
                  .then(data => {
                      if (data.tersedia) {
                          btnAjukan.disabled = false; // Aktifkan tombol jika tersedia
                      } else {
                          btnAjukan.disabled = true; // Nonaktifkan tombol jika tidak tersedia
                          alert('Fasilitas sudah dipinjam pada tanggal ini. Silakan pilih tanggal lain.');
                      }
                  })
                  .catch(error => console.error('Terjadi kesalahan:', error));
              } else {
                  btnAjukan.disabled = true; // Nonaktifkan tombol jika tidak ada tanggal
              }
          });
      </script>
      
      
    
    </main>
    
      

      <!-- ======= Footer ======= -->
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