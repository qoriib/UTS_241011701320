<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Toko Mainan Anak')</title>
  <link href="{{ asset('Bootstrap/bootstrap.min.css') }}" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .navbar-brand {
      font-weight: 600;
    }
    footer {
      margin-top: 4rem;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container justify-content-center">
      <a class="navbar-brand" href="{{ url('/') }}">Toko Mainan Anak</a>
    </div>
  </nav>

  <main class="container py-5">
    @yield('content')
  </main>

  <script src="{{ asset('Bootstrap/bootstrap.min.js') }}"></script>
</body>
</html>