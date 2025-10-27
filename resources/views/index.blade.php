@extends('layout')

@section('title', 'Daftar Mainan Anak')

@section('content')
<!-- 🔹 Bagian Judul & Deskripsi -->
<section id="produk" class="text-center mb-5">
  <h2 class="fw-bold">Koleksi Mainan Terbaru</h2>
  <p class="text-muted">Temukan berbagai mainan edukatif dan kreatif yang disukai anak-anak.</p>
</section>

<!-- 🔹 Grid Produk -->
<div class="row">
  @foreach($toys as $toy)
    <div class="col-md-4 mb-4">
      <div class="card h-100 border-0 shadow-sm hover-shadow">
        <div class="position-relative">
          <img src="{{ asset('assets/images/' . $toy->image) }}" 
               class="card-img-top" alt="{{ $toy->name }}" 
               style="height: 250px; object-fit: cover; border-top-left-radius: .5rem; border-top-right-radius: .5rem;">
          <span class="badge bg-primary position-absolute top-0 start-0 m-2">{{ $toy->category }}</span>
          <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">{{ $toy->age_group }}</span>
        </div>
        <div class="card-body">
          <h5 class="card-title fw-bold text-dark">{{ $toy->name }}</h5>
          <p class="fw-semibold text-primary mb-1">Rp {{ number_format($toy->price, 0, ',', '.') }}</p>
          <p class="small text-secondary mb-3">{{ Str::limit($toy->description, 80) }}</p>
          <a href="{{ route('toys.show', $toy->id) }}" class="btn btn-outline-primary btn-sm w-100 mt-auto">
            <i class="bi bi-eye"></i> Lihat Detail
          </a>
        </div>
      </div>
    </div>
  @endforeach
</div>

<!-- 🔹 Bagian Tentang -->
<section id="tentang" class="mt-5 py-5 bg-light rounded-4 text-center shadow-sm">
  <h3 class="fw-bold mb-3">Tentang Kami</h3>
  <p class="text-muted mb-0 mx-auto" style="max-width: 700px;">
    Toko Mainan Anak hadir untuk menghadirkan senyum dan kreativitas kepada anak-anak Indonesia.
    Kami percaya bahwa bermain adalah bagian penting dari proses belajar dan tumbuh kembang anak.
    Produk kami dipilih dengan cermat untuk memastikan keamanan, edukasi, dan kesenangan.
  </p>
</section>
@endsection