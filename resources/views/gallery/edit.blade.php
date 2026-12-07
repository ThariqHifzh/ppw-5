@extends('layouts.master')

@section('title', 'Edit Gambar | Prestasi KMID')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Edit Gambar</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control"
                       value="{{ old('title', $gallery->title) }}">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea id="description" name="description" rows="4"
                          class="form-control">{{ old('description', $gallery->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="prestasi_id" class="form-label">Prestasi Terkait</label>
                <select id="prestasi_id" name="prestasi_id" class="form-select">
                    <option value="">-- Tidak terkait --</option>
                    @foreach ($daftar_prestasi as $p)
                        <option value="{{ $p->id }}"
                            {{ old('prestasi_id', $gallery->prestasi_id) == $p->id ? 'selected' : '' }}>
                            {{ $p->judul }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="picture" class="form-label">Gambar</label>

                @if ($gallery->picture)
                    <div class="mb-2">
                        <img src="{{ asset('storage/gallery/' . $gallery->picture) }}"
                             alt="Gambar saat ini" class="rounded" style="max-height: 150px;">
                        <div><small class="text-muted">Gambar saat ini</small></div>
                    </div>
                @endif

                <input type="file" id="picture" name="picture" class="form-control" accept="image/png,image/jpeg">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>

            <p><small><span class="text-danger">*</span> Wajib diisi.</small></p>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection