@extends('layout')

@section('title', $toy->name)

@section('content')
<!-- 🔹 Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb bg-white p-3 shadow-sm rounded">
    <li class="breadcrumb-item"><a href="{{ route('toys.index') }}" class="text-decoration-none text-primary">Beranda</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $toy->name }}</li>
  </ol>
</nav>

<!-- 🔹 Detail Produk -->
<div class="card shadow-lg border-0 mb-5">
  <div class="row g-0">
    <div class="col-md-5">
      <img src="{{ asset('assets/images/' . $toy->image) }}" 
           class="img-fluid rounded-start w-100 h-100" 
           alt="{{ $toy->name }}" 
           style="object-fit: cover;">
    </div>

    <div class="col-md-7">
      <div class="card-body p-5">
        <h2 class="fw-bold mb-2">{{ $toy->name }}</h2>
        <span class="badge bg-primary me-2">{{ $toy->category }}</span>
        <span class="badge bg-warning text-dark">{{ $toy->age_group }}</span>

        <h3 class="text-primary fw-bold mt-4 mb-3">Rp {{ number_format($toy->price, 0, ',', '.') }}</h3>

        <p class="fs-6 mb-4">{{ $toy->description }}</p>

        <div class="mt-4 d-flex flex-wrap align-items-center gap-2">
          <a href="{{ route('toys.index') }}" class="btn btn-outline-secondary px-4">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
          <a href="#" class="btn btn-primary px-4">
            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 🔹 Section Rekomendasi -->
<section class="mt-5">
  <h4 class="fw-bold mb-3">Rekomendasi Lainnya</h4>
  <div class="row">
    @foreach($relatedToys ?? [] as $related)
      <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="{{ asset('assets/images/' . $related->image) }}" 
               class="card-img-top" alt="{{ $related->name }}" 
               style="height: 180px; object-fit: cover;">
          <div class="card-body text-center">
            <h6 class="fw-semibold">{{ $related->name }}</h6>
            <p class="text-primary fw-bold mb-1">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
            <a href="{{ route('toys.show', $related->id) }}" class="btn btn-outline-primary btn-sm w-100">Detail</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endsection