@extends('layouts.master')

@section('title', 'Tambah Gambar | Prestasi KMID')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Tambah Gambar</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea id="description" name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="picture" class="form-label">Gambar <span class="text-danger">*</span></label>
                <input type="file" id="picture" name="picture" class="form-control" accept="image/png,image/jpeg">
                <small class="text-muted">JPG, JPEG, atau PNG. Maksimal 2 MB.</small>
            </div>

            <p><small><span class="text-danger">*</span> Wajib diisi.</small></p>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection