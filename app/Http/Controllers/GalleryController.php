<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Prestasi;

class GalleryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $galleries = Gallery::whereNotNull('picture')
            ->where('picture', '!=', '')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('gallery.index', compact('galleries'));
    }

    public function create()
    {
        $daftar_prestasi = Prestasi::orderBy('judul')->get();

        return view('gallery.create', compact('daftar_prestasi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|max:255',
            'description' => 'required',
            'picture'     => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'prestasi_id' => 'nullable|exists:prestasis,id',
        ]);

        $validated['picture'] = $this->simpanGambar($request);

        Gallery::create($validated);

        return redirect()->route('gallery.index')
            ->with('success', 'Berhasil menambahkan data baru.');
    }

    public function edit(Gallery $gallery)
    {
        $daftar_prestasi = Prestasi::orderBy('judul')->get();

        return view('gallery.edit', compact('gallery', 'daftar_prestasi'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title'       => 'required|max:255',
            'description' => 'required',
            'picture'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'prestasi_id' => 'nullable|exists:prestasis,id',
        ]);

        unset($validated['picture']);

        if ($request->hasFile('picture')) {
            $this->hapusGambar($gallery->picture);
            $validated['picture'] = $this->simpanGambar($request);
        }

        $gallery->update($validated);

        return redirect()->route('gallery.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->hapusGambar($gallery->picture);
        $gallery->delete();

        return redirect()->route('gallery.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    private function simpanGambar(Request $request): string
    {
        $file = $request->file('picture');
        $nama = uniqid() . time() . '.' . $file->extension();
        $file->storeAs('gallery', $nama, 'public');

        return $nama;
    }

    private function hapusGambar(?string $nama): void
    {
        if ($nama) {
            Storage::disk('public')->delete('gallery/' . $nama);
        }
    }
}