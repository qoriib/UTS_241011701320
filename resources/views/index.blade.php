@extends('layout')

@section('title', 'Daftar Mainan Anak')

@section('content')
<div class="row">
  @foreach($toys as $toy)
    <div class="col-md-4 mb-4">
      <div class="card h-100 border-0 shadow-sm">
        <img src="{{ asset('assets/images/' . $toy->image) }}" class="card-img-top" alt="{{ $toy->name }}">
        <div class="card-body">
          <h5 class="card-title fw-bold">{{ $toy->name }}</h5>
          <p class="text-muted mb-1"><strong>Kategori:</strong> {{ $toy->category }}</p>
          <p class="text-muted mb-1"><strong>Usia:</strong> {{ $toy->age_group }}</p>
          <p class="fw-semibold text-primary mt-2">Rp {{ number_format($toy->price, 0, ',', '.') }}</p>
          <p class="small text-secondary">{{ Str::limit($toy->description, 90) }}</p>
          <a href="{{ route('toys.show', $toy->id) }}" class="btn btn-outline-primary btn-sm w-100 mt-2">Lihat Detail</a>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection