@extends('layouts.master')

@section('title', 'Daftar Prestasi | Prestasi KMID')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Daftar Prestasi</h4>
    <small class="text-muted">Pilih prestasi untuk melihat galerinya.</small>
</div>

@if ($prestasis->count() > 0)
    <div class="row">
        @foreach ($prestasis as $prestasi)
            <div class="col-6 col-md-4 col-xl-3 mb-4">
                <a href="{{ route('prestasi.detail', $prestasi->prestasi_seo) }}"
                   class="text-decoration-none">
                    <div class="card h-100">
                        @if ($prestasi->foto)
                            <img src="{{ asset('storage/' . $prestasi->foto) }}"
                                 alt="{{ $prestasi->judul }}"
                                 class="card-img-top"
                                 style="height: 180px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-label-secondary"
                                 style="height: 180px;">
                                <i class="bx bx-trophy" style="font-size: 3.5rem;"></i>
                            </div>
                        @endif

                        <div class="card-body p-3">
                            <h6 class="mb-1">{{ $prestasi->judul }}</h6>
                            <small class="text-muted">{{ $prestasi->lomba }}</small>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="d-flex">
        {{ $prestasis->links() }}
    </div>
@else
    <div class="alert alert-warning">Belum ada prestasi.</div>
@endif
@endsection