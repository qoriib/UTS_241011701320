@extends('layout')

@section('title', $toy->name)

@section('content')
<div class="card shadow-lg border-0 mb-5">
  <div class="row g-0">
    <div class="col-md-5">
      <img src="{{ asset('assets/images/' . $toy->image) }}" class="img-fluid rounded-start w-100" alt="{{ $toy->name }}">
    </div>
    <div class="col-md-7">
      <div class="card-body p-4">
        <h3 class="fw-bold">{{ $toy->name }}</h3>
        <p class="text-muted"><strong>Kategori:</strong> {{ $toy->category }}</p>
        <p class="text-muted"><strong>Usia:</strong> {{ $toy->age_group }}</p>
        <h4 class="text-primary fw-bold mb-3">Rp {{ number_format($toy->price, 0, ',', '.') }}</h4>
        <p class="fs-6">{{ $toy->description }}</p>

        <div class="mt-4">
          <a href="{{ route('toys.index') }}" class="btn btn-secondary me-2">← Kembali</a>
          <a href="#" class="btn btn-primary">Tambah ke Keranjang</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection