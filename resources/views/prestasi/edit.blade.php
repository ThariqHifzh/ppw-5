@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Edit Prestasi</h4>

        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('prestasi.update', $prestasi->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Prestasi <span class="text-danger">*</span></label>
                <input type="text" id="judul" name="judul" class="form-control"
                       value="{{ old('judul', $prestasi->judul) }}">
            </div>

            <div class="mb-3">
                <label for="divisi" class="form-label">Divisi <span class="text-danger">*</span></label>
                <select id="divisi" name="divisi" class="form-select">
                    <option value="">-- Pilih Divisi --</option>
                    @foreach (['Video Digital', 'Inovasi Digital', 'Desain Digital', 'Teknologi'] as $d)
                        <option value="{{ $d }}" {{ old('divisi', $prestasi->divisi) == $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="jenis" class="form-label">Jenis Prestasi <span class="text-danger">*</span></label>
                <select id="jenis" name="jenis" class="form-select">
                    @foreach (['Individu', 'Tim'] as $j)
                        <option value="{{ $j }}" {{ old('jenis', $prestasi->jenis) == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="lomba" class="form-label">Lomba <span class="text-danger">*</span></label>
                <input type="text" id="lomba" name="lomba" class="form-control"
                       value="{{ old('lomba', $prestasi->lomba) }}">
            </div>

            <div class="mb-3">
                <label for="hadiah" class="form-label">Hadiah (Rp) <span class="text-danger">*</span></label>
                <input type="text" id="hadiah" name="hadiah" class="form-control"
                       value="{{ old('hadiah', $prestasi->hadiah) }}">
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                <input type="date" id="tanggal" name="tanggal" class="form-control"
                       value="{{ old('tanggal', $prestasi->tanggal ? \Carbon\Carbon::parse($prestasi->tanggal)->format('Y-m-d') : '') }}"
                       autocomplete="off">
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto Prestasi</label>

                @if ($prestasi->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $prestasi->foto) }}" alt="Foto saat ini"
                             class="rounded" style="max-height: 150px;">
                        <div><small class="text-muted">Foto saat ini</small></div>
                    </div>
                @endif

                <input type="file" id="foto" name="foto" class="form-control" accept="image/png,image/jpeg">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. JPG, JPEG, atau PNG, maksimal 2 MB.</small>
            </div>

            <p><small><span class="text-danger">*</span> Wajib diisi.</small></p>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('prestasi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection