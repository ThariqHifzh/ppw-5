@extends('layouts.master')

@section('title', $prestasi->judul . ' | Prestasi KMID')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">{{ $prestasi->judul }}</h4>
    <a href="{{ route('prestasi.daftar') }}" class="btn btn-secondary">Kembali</a>
</div>

{{-- Informasi prestasi --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            @if ($prestasi->foto)
                <div class="col-md-3 mb-3 mb-md-0">
                    <img src="{{ asset('storage/' . $prestasi->foto) }}"
                         alt="{{ $prestasi->judul }}" class="img-fluid rounded">
                </div>
            @endif

            <div class="{{ $prestasi->foto ? 'col-md-9' : 'col-12' }}">
                <div class="mb-2">
                    <span class="badge bg-label-primary">{{ $prestasi->divisi }}</span>
                </div>
                <p class="mb-1"><strong>Lomba:</strong> {{ $prestasi->lomba }}</p>
                <p class="mb-1">
                    <strong>Hadiah:</strong>
                    Rp {{ number_format($prestasi->hadiah, 0, ',', '.') }}
                </p>
                <p class="mb-0">
                    <strong>Tanggal:</strong>
                    {{ \Carbon\Carbon::parse($prestasi->tanggal)->format('d/m/Y') }}
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Galeri --}}
<h5 class="fw-bold mb-3">Galeri</h5>

@if ($galeris->count() > 0)
    <div class="row">
        @foreach ($galeris as $data)
            <div class="col-6 col-md-4 mb-4">
                <div class="card h-100">
                    <a href="{{ asset('storage/gallery/' . $data->picture) }}"
                       data-lightbox="prestasi-{{ $prestasi->id }}"
                       data-title="{{ $data->description }}">
                        <img src="{{ asset('storage/gallery/' . $data->picture) }}"
                             alt="{{ $data->title }}"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;">
                    </a>
                    <div class="card-body p-3">
                        <h6 class="mb-0">{{ $data->title }}</h6>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex">
        {{ $galeris->links() }}
    </div>
@else
    <div class="alert alert-warning">Belum ada foto galeri untuk prestasi ini.</div>
@endif
@endsection