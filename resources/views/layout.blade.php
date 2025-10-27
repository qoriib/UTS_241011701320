<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Toko Mainan Anak - 241011701320')</title>
  <link href="{{ asset('Bootstrap/bootstrap.min.css') }}" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Poppins", sans-serif;
    }
    .top-bar {
      background: #0d6efd;
      color: #fff;
      font-size: 0.9rem;
      padding: 5px 0;
    }
    .top-bar a {
      color: #fff;
      text-decoration: none;
      margin-left: 10px;
    }
    footer {
      background: #0d6efd;
      color: white;
      margin-top: 4rem;
      padding-top: 40px;
      border-top-left-radius: 30px;
      border-top-right-radius: 30px;
    }
    footer a {
      color: #fff;
      text-decoration: none;
    }
    footer a:hover {
      text-decoration: underline;
    }
    .footer-bottom {
      background: #0b5ed7;
      text-align: center;
      padding: 10px 0;
      margin-top: 20px;
    }
    .social-icons a {
      color: #fff;
      margin-right: 10px;
      font-size: 1.2rem;
      transition: 0.3s;
    }
    .social-icons a:hover {
      color: #ffd966;
    }
  </style>
</head>
<body>
  <div class="top-bar">
    <div class="container d-flex justify-content-center">
      <div>
        <span>0812-3456-7890</span> |
        <span>info@tokomainananak.com</span>
      </div>
    </div>
  </div>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ url('/') }}">
        Toko Mainan Anak
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-lg-center">
          <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
        </ul>
        <a href="#produk" class="btn btn-light btn-sm ms-lg-3">Belanja Sekarang</a>
      </div>
    </div>
  </nav>
  <main class="container py-5">
    @yield('content')
  </main>
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-4">
          <h5 class="fw-bold">Tentang Kami</h5>
          <p>Toko Mainan Anak menyediakan berbagai jenis mainan edukatif, kreatif, dan menyenangkan untuk mendukung tumbuh kembang anak.</p>
        </div>
        <div class="col-md-4 mb-4">
          <h5 class="fw-bold">Navigasi Cepat</h5>
          <ul class="list-unstyled">
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li><a href="#produk">Produk</a></li>
            <li><a href="#tentang">Tentang Kami</a></li>
            <li><a href="#kontak">Hubungi Kami</a></li>
          </ul>
        </div>
        <div class="col-md-4 mb-4" id="kontak">
          <h5 class="fw-bold">Hubungi Kami</h5>
          <p><i class="bi bi-geo-alt-fill"></i> Jl. Anak Ceria No. 10, Bandar Lampung</p>
          <p><i class="bi bi-telephone-fill"></i> 0812-3456-7890</p>
          <p><i class="bi bi-envelope-fill"></i> info@tokomainananak.com</p>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <small>© Hak cipta dilindungi</small>
    </div>
  </footer>
  <script src="{{ asset('Bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>