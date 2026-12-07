@extends('layouts.master')

@section('title', 'Gallery | Prestasi KMID')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Gallery</h4>
    <a href="{{ route('gallery.create') }}" class="btn btn-primary">+ Tambah Gambar</a>
</div>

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

@if ($galleries->count() > 0)
    <div class="row">
        @foreach ($galleries as $gallery)
            <div class="col-6 col-md-4 col-xl-3 mb-4">
                <div class="card h-100">
                    <a href="{{ asset('storage/gallery/' . $gallery->picture) }}"
                       data-lightbox="gallery"
                       data-title="{{ $gallery->title }} - {{ $gallery->description }}">
                        <img src="{{ asset('storage/gallery/' . $gallery->picture) }}"
                             alt="{{ $gallery->title }}"
                             class="card-img-top"
                             style="height: 180px; object-fit: cover;">
                    </a>

                    <div class="card-body p-3">
                        <h6 class="mb-1">{{ $gallery->title }}</h6>
                        <p class="text-muted small mb-0">
                            {{ \Illuminate\Support\Str::limit($gallery->description, 60) }}
                        </p>
                    </div>

                    <div class="card-footer d-flex gap-2 p-3">
                        <a href="{{ route('gallery.edit', $gallery->id) }}"
                           class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('gallery.destroy', $gallery->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex">
        {{ $galleries->links() }}
    </div>
@else
    <div class="alert alert-warning">Tidak ada data.</div>
@endif
@endsection