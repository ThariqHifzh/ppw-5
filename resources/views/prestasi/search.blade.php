<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian - Prestasi KMID</title>

    <link rel="stylesheet" href="{{ asset('css/prestasi.css') }}">
</head>

<body>
    <div class="container">

        <div class="top-bar">
            <h1>Prestasi KMID</h1>

            <a href="{{ route('prestasi.create') }}" class="btn btn-tambah">
                + Tambah Prestasi
            </a>
        </div>

        <form method="GET" action="{{ route('prestasi.search') }}" class="filter-form">
            <input type="text" name="kata" placeholder="Cari judul atau lomba" value="{{ $cari }}">
            <button type="submit">Cari</button>
            <a href="{{ route('prestasi.index') }}" class="btn btn-reset">Reset</a>
        </form>

        {{-- POTONGAN MODUL 1: notifikasi jumlah hasil ditemukan --}}
        @if (count($data_prestasi))
            <div class="alert">
                Ditemukan <strong>{{ $data_prestasi->total() }}</strong> data dengan kata:
                <strong>{{ $cari }}</strong>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Prestasi</th>
                            <th>Divisi</th>
                            <th>Lomba</th>
                            <th>Hadiah</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($data_prestasi as $prestasi)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $prestasi->judul }}</td>
                                <td>{{ $prestasi->divisi }}</td>
                                <td>{{ $prestasi->lomba }}</td>
                                <td>Rp {{ number_format($prestasi->hadiah, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($prestasi->tanggal)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="aksi">
                                        <a href="{{ route('prestasi.edit', $prestasi->id) }}" class="btn-edit">Edit</a>

                                        <form action="{{ route('prestasi.destroy', $prestasi->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-hapus">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="pagination">
                    {{ $data_prestasi->withQueryString()->links() }}
                </div>

                <div class="total-data">
                    <strong>Jumlah Prestasi: {{ $data_prestasi->total() }}</strong>
                </div>
            </div>


        @else
            <div class="alert alert-error">
                <h4>Data {{ $cari }} tidak ditemukan</h4>
                <a href="{{ route('prestasi.index') }}" class="btn btn-reset">Kembali</a>
            </div>
        @endif

    </div>
</body>

</html>