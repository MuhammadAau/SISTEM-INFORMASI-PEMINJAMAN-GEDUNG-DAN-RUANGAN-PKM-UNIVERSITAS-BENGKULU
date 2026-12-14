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
          <!-- Dropdown Filter -->
          <div class="filter-container">
            <label for="filter" class="mr-2">Pilih Tipe Fasilitas:</label>
            <select id="filter" class="form-select" onchange="filterFacilities()">
              <option value="all">Semua</option>
              <option value="Gedung">Gedung</option>
              <option value="Ruangan">Ruangan</option>
            </select>
          </div>
        </div><!-- End Page Title -->
      
        <section class="section dashboard">
          <div class="row" id="facilities-container">
            <!-- Facility Cards -->
            @foreach($fasilitas as $facility)
            @php
            // Mengambil semua peminjaman dengan status 'digunakan' dan menggabungkan borrow_date-nya
            $dates = $facility->cpeminjamans->where('s_peminjaman', 'digunakan')->pluck('borrow_date')->implode(', ');
          @endphp
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4 facility-card" data-type="{{ $facility->type }}">
              <div class="card h-100">
                <img src="{{ asset('storage/' . $facility->image) }}" class="card-img-top img-fluid" alt="{{ $facility->name }}">
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title">{{ $facility->name }}</h5>
                  <p class="card-text">{{ $facility->type }} - {{ $facility->status }}</p>
                  <div class="mt-auto d-flex justify-content-between">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#facilityModal" 
                            data-id="{{ $facility->id }}" 
                            data-name="{{ $facility->name }}" 
                            data-capacity="{{ $facility->capacity }}" 
                            data-facilities="{{ $facility->facilities }}" 
                            data-condition="{{ $facility->condition }}" 
                            data-status="{{ $facility->status }}"
                            data-dates="{{ $dates }}">Detail</button>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </section>
      </main><!-- End #main -->
      
      <!-- Modal untuk Detail Fasilitas -->
      <div class="modal fade" id="facilityModal" tabindex="-1" aria-labelledby="facilityModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="facilityModalLabel">Detail Fasilitas</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div><strong>Nama Fasilitas:</strong> <span id="modalName"></span></div>
              <div><strong>Kapasitas:</strong> <span id="modalCapacity"></span></div>
              <div><strong>Fasilitas Tambahan:</strong> <span id="modalFacilities"></span></div>
              <div><strong>Kondisi:</strong> <span id="modalCondition"></span></div>
              <div><strong>Status:</strong> <span id="modalStatus"></span></div>
              <div><strong>Tanggal Digunakan:</strong> <span id="modalDates"></span></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
      </div>
      
      
      
      <!-- CSS Internal -->
      <style>
        .card-img-top {
          width: 100%;
          height: 200px;
          object-fit: cover;
        }
      
        .card {
          display: flex;
          flex-direction: column;
          height: 100%;
        }
      
        .card-body {
          display: flex;
          flex-direction: column;
          justify-content: space-between;
        }
      
        .card-title, .card-text {
          margin-bottom: 1rem;
        }
      
        .mt-auto {
          margin-top: auto;
        }
      
        .btn {
          flex: 1;
          margin: 0 0.25rem;
        }
      
        .d-flex {
          display: flex;
          gap: 0.5rem;
        }
      
        /* Styling untuk filter dropdown */
        .filter-container {
          margin-bottom: 20px;
        }
        .form-select {
          width: auto;
          display: inline-block;
        }
        .btn-danger {
        background-color: red !important;
        border-color: red !important;
        }
      </style>
      
      <!-- JavaScript untuk Filter dan Modal -->
      <script>
        // Fungsi untuk memfilter fasilitas
        function filterFacilities() {
          var filterValue = document.getElementById('filter').value;
          var facilities = document.querySelectorAll('.facility-card');
      
          facilities.forEach(function(facility) {
            var type = facility.getAttribute('data-type');
      
            // Menyembunyikan atau menampilkan fasilitas berdasarkan pilihan filter
            if (filterValue === 'all' || type === filterValue) {
              facility.style.display = 'block';
            } else {
              facility.style.display = 'none';
            }
          });
        }
      
// Mengatur data modal ketika tombol detail ditekan
var facilityModal = document.getElementById('facilityModal');
facilityModal.addEventListener('show.bs.modal', function (event) {
  var button = event.relatedTarget;
  var name = button.getAttribute('data-name');
  var capacity = button.getAttribute('data-capacity');
  var facilities = button.getAttribute('data-facilities');
  var condition = button.getAttribute('data-condition');
  var status = button.getAttribute('data-status');
  var dates = button.getAttribute('data-dates');

  var modalName = facilityModal.querySelector('#modalName');
  var modalCapacity = facilityModal.querySelector('#modalCapacity');
  var modalFacilities = facilityModal.querySelector('#modalFacilities');
  var modalCondition = facilityModal.querySelector('#modalCondition');
  var modalStatus = facilityModal.querySelector('#modalStatus');
  var modalDates = facilityModal.querySelector('#modalDates');

  modalName.textContent = name;
  modalCapacity.textContent = capacity;
  modalFacilities.textContent = facilities;
  modalCondition.textContent = condition;
  modalStatus.textContent = status;
  modalDates.textContent = dates;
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