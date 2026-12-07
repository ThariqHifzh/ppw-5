@extends('layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Prestasi KMID</h4>
    <a href="{{ route('prestasi.create') }}" class="btn btn-primary">
        + Tambah Prestasi
    </a>
</div>

{{-- Notifikasi --}}
@if (Session::has('pesan'))
    <div class="alert alert-success alert-dismissible" role="alert">
        {{ Session::get('pesan') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Search box --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('prestasi.search') }}" class="row g-2">
            <div class="col-md-8">
                <input type="text" name="kata" class="form-control"
                       placeholder="Cari judul atau lomba" value="{{ request('kata') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('prestasi.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Daftar Prestasi (card) --}}
@if ($data_prestasi->isEmpty())
    <div class="alert alert-warning">Prestasi tidak ditemukan.</div>
@else
    <div class="row">
        @foreach ($data_prestasi as $prestasi)
            <div class="col-md-6 col-xl-4 mb-4">
                <div class="card h-100">
                    {{-- Foto --}}
                    @if ($prestasi->foto)
                        <img src="{{ asset('storage/' . $prestasi->foto) }}"
                             alt="Foto {{ $prestasi->judul }}"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-label-secondary"
                             style="height: 200px;">
                            <i class="bx bx-trophy" style="font-size: 4rem;"></i>
                        </div>
                    @endif

                    <div class="card-body">
                        <div class="mb-2">
                            <span class="badge bg-label-primary">{{ $prestasi->divisi }}</span>
                            <span class="badge bg-label-info">{{ $prestasi->jenis ?? 'Individu' }}</span>
                        </div>

                        <h5 class="card-title mb-1">{{ $prestasi->judul }}</h5>
                        <p class="text-muted mb-3">{{ $prestasi->lomba }}</p>

                        <p class="mb-1">
                            <i class="bx bx-money me-1"></i>
                            Rp {{ number_format($prestasi->hadiah, 0, ',', '.') }}
                        </p>
                        <p class="mb-0">
                            <i class="bx bx-calendar me-1"></i>
                            {{ \Carbon\Carbon::parse($prestasi->tanggal)->format('d/m/Y') }}
                        </p>
                    </div>

                    <div class="card-footer d-flex gap-2">

                        @if ($prestasi->prestasi_seo)
                            <a href="{{ route('prestasi.detail', $prestasi->prestasi_seo) }}"
                            class="btn btn-sm btn-info">Galeri</a>
                        @endif

                        <a href="{{ route('prestasi.edit', $prestasi->id) }}"
                           class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('prestasi.destroy', $prestasi->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination dan Total Data --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            {{ $data_prestasi->withQueryString()->links() }}
        </div>
        <div>
            <strong>Jumlah Prestasi: {{ $total_prestasi }}</strong>
        </div>
    </div>
@endif

{{-- Statistik --}}
<h5 class="fw-bold mb-3">Statistik Prestasi KMID</h5>
<div class="row">
    <div class="col-md-6 col-xl-3 mb-4">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-1">Total Prestasi</p>
                <h4 class="mb-0">{{ $total_prestasi }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3 mb-4">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-1">Total Hadiah</p>
                <h4 class="mb-0">Rp {{ number_format($total_hadiah ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3 mb-4">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-1">Hadiah Tertinggi</p>
                <h4 class="mb-0">Rp {{ number_format($hadiah_tertinggi ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3 mb-4">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-1">Hadiah Terendah</p>
                <h4 class="mb-0">Rp {{ number_format($hadiah_terendah ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>
@endsection