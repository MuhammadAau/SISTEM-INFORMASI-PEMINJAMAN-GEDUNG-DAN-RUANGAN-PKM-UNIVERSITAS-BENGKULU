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
    
      <main id="main" class="main">
        <div class="pagetitle">
            <h1>Data Gedung dan Ruangan</h1>
        </div>
    
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Daftar Gedung dan Ruangan</h5>
                            <p>Anda dapat menambahkan, mengedit, dan menghapus data gedung atau ruangan di tabel ini.</p>
    
                            <!-- Button to Open the Modal -->
                            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
                                Tambah Data
                            </button>
    
                            <!-- Table -->
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Gambar</th>
                                        <th>Tipe</th>
                                        <th>Nama</th>
                                        <th>Kapasitas</th>
                                        <th>Fasilitas</th>
                                        <th>Kondisi</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($fasilitas as $fasilitas)
                                    <tr>
                                        <td>{{ $fasilitas->id }}</td>
                                        <td>
                                            <img src="{{ $fasilitas->image ? asset('storage/' . $fasilitas->image) : asset('default-image.jpg') }}" 
                                                 alt="Gambar" 
                                                 class="img-thumbnail" 
                                                 style="width: 100px;">
                                        </td>
                                        <td>{{ $fasilitas->type }}</td>
                                        <td>{{ $fasilitas->name }}</td>
                                        <td>{{ $fasilitas->capacity }}</td>
                                        <td>
                                            <ul>
                                                @if (is_string($fasilitas->facilities))
                                                    @foreach (explode(',', $fasilitas->facilities) as $facility)
                                                        <li>- {{ $facility }}</li>
                                                    @endforeach
                                                @else
                                                    <li>Data fasilitas tidak valid</li>
                                                @endif
                                            </ul>
                                        </td>
                                        <td>{{ ucfirst($fasilitas->condition) }}</td>
                                        <td>{{ ucfirst($fasilitas->status) }}</td>
                                        <td>
                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal-{{ $fasilitas->id }}">
                                                Edit
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                                    onclick="document.getElementById('deleteForm').action='{{ route('fasilitas.destroy', $fasilitas->id) }}'">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
    
                                    <!-- Modal Edit Data -->
                                    <div class="modal fade" id="editModal-{{ $fasilitas->id }}" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('fasilitas.update', $fasilitas->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editModalLabel">Edit Data</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="image" class="form-label">Gambar</label>
                                                            <input type="file" class="form-control" name="image" accept="image/*">
                                                            <img src="{{ asset('storage/' . $fasilitas->image) }}" class="mt-2 img-thumbnail" style="width: 100px;">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="type" class="form-label">Tipe</label>
                                                            <select class="form-select" name="type" required>
                                                                <option value="Gedung" {{ $fasilitas->type == 'Gedung' ? 'selected' : '' }}>Gedung</option>
                                                                <option value="Ruangan" {{ $fasilitas->type == 'Ruangan' ? 'selected' : '' }}>Ruangan</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Nama</label>
                                                            <input type="text" class="form-control" name="name" value="{{ $fasilitas->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="capacity" class="form-label">Kapasitas</label>
                                                            <input type="number" class="form-control" name="capacity" value="{{ $fasilitas->capacity }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="facilities" class="form-label">Fasilitas (Pisahkan dengan koma)</label>
                                                            <input type="text" class="form-control" name="facilities" value="{{ implode(', ', explode(',', $fasilitas->facilities))}}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="condition" class="form-label">Kondisi</label>
                                                            <select class="form-select" name="condition" required>
                                                                <option value="Baik" {{ $fasilitas->condition == 'Baik' ? 'selected' : '' }}>Baik</option>
                                                                <option value="Rusak" {{ $fasilitas->condition == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="status" class="form-label">Status</label>
                                                            <select class="form-select" name="status" required>
                                                                <option value="Tersedia" {{ $fasilitas->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                                <option value="Dipinjam" {{ $fasilitas->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
    
                            <!-- Modal Tambah Data -->
                            <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('fasilitas.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="createModalLabel">Tambah Data</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="image" class="form-label">Gambar</label>
                                                    <input type="file" class="form-control" name="image" accept="image/*" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="type" class="form-label">Tipe</label>
                                                    <select class="form-select" name="type" required>
                                                        <option value="Gedung">Gedung</option>
                                                        <option value="Ruangan">Ruangan</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Nama</label>
                                                    <input type="text" class="form-control" name="name" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="capacity" class="form-label">Kapasitas</label>
                                                    <input type="number" class="form-control" name="capacity" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="facilities" class="form-label">Fasilitas (Pisahkan dengan koma)</label>
                                                    <input type="text" class="form-control" name="facilities" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="condition" class="form-label">Kondisi</label>
                                                    <select class="form-select" name="condition" required>
                                                        <option value="Baik">Baik</option>
                                                        <option value="Rusak">Rusak</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    <select class="form-select" name="status" required>
                                                        <option value="Tersedia">Tersedia</option>
                                                        <option value="Dipinjam">Dipinjam</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
    
                            <!-- Modal Hapus Data -->
                            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form id="deleteForm" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel">Hapus Data</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Apakah Anda yakin ingin menghapus data ini?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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