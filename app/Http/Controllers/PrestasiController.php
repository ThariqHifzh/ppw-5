<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['daftar', 'detail']);
    }

    public function index()
    {
        $batas = 5;

        $data_prestasi = Prestasi::orderBy('tanggal', 'desc')
            ->paginate($batas);

        $no = ($data_prestasi->currentPage() - 1) * $batas + 1;

        // Statistik keseluruhan prestasi
        $total_prestasi = Prestasi::count();
        $total_hadiah = Prestasi::sum('hadiah');
        $hadiah_tertinggi = Prestasi::max('hadiah') ?? 0;
        $hadiah_terendah = Prestasi::min('hadiah') ?? 0;

        return view('prestasi.index', compact(
            'data_prestasi',
            'no',
            'total_prestasi',
            'total_hadiah',
            'hadiah_tertinggi',
            'hadiah_terendah'
        ));
    }


    public function search(Request $request)
    {
        $batas = 5;
        $cari = $request->kata;

        $data_prestasi = Prestasi::where('judul', 'like', '%' . $cari . '%')
            ->orWhere('lomba', 'like', '%' . $cari . '%')
            ->orderBy('tanggal', 'desc')
            ->paginate($batas)
            ->withQueryString();

        $no = ($data_prestasi->currentPage() - 1) * $batas + 1;

        return view('prestasi.search', compact('data_prestasi', 'no', 'cari'));
    }

 
    public function create()
    {
        return view('prestasi.create');
    }

 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'divisi'  => 'required',
            'lomba'   => 'required|string|max:255',
            'hadiah'  => 'required|numeric',
            'tanggal' => 'required|date',
            'foto'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        unset($validated['foto']);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('prestasi', 'public');
        }

        $validated['prestasi_seo'] = Prestasi::buatSlug($validated['judul']);
        Prestasi::create($validated);

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $prestasi = Prestasi::findOrFail($id);

        return view('prestasi.edit', compact('prestasi'));
    }

    public function update(Request $request, $id)
    {
        $prestasi = Prestasi::findOrFail($id);

        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'divisi'  => 'required',
            'jenis'   => 'required|in:Individu,Tim',
            'lomba'   => 'required|string|max:255',
            'hadiah'  => 'required|numeric',
            'tanggal' => 'required|date',
            'foto'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        unset($validated['foto']);

        if ($request->hasFile('foto')) {
            if ($prestasi->foto) {
                Storage::disk('public')->delete($prestasi->foto);
            }
            $validated['foto'] = $request->file('foto')->store('prestasi', 'public');
        }

        // Slug hanya dibuat ulang kalau judul berubah (URL lama tidak dirusak tanpa alasan)
        if ($prestasi->judul !== $validated['judul']) {
            $validated['prestasi_seo'] = Prestasi::buatSlug($validated['judul'], $prestasi->id);
        }

        $prestasi->update($validated);

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $prestasi = Prestasi::findOrFail($id);

        // Hapus file foto dari storage supaya tidak menumpuk
        if ($prestasi->foto) {
            Storage::disk('public')->delete($prestasi->foto);
        }

        $prestasi->delete();

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil dihapus.');
    }

    public function daftar()
    {
        $prestasis = Prestasi::orderBy('judul')->paginate(12);

        return view('prestasi.daftar', compact('prestasis'));
    }

    public function detail($slug)
    {
        $prestasi = Prestasi::where('prestasi_seo', $slug)->firstOrFail();
        $galeris  = $prestasi->galleries()->orderBy('id', 'desc')->paginate(6);

        return view('prestasi.detail', compact('prestasi', 'galeris'));
    }
}