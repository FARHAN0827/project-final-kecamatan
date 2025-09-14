<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::latest()->paginate(5);
        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        return view('admin.kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|max:255',
            'deskripsi'     => 'required',
            'tanggal'       => 'required|date',
            'waktu'         => 'required',
            'lokasi'        => 'required',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->except('gambar');
        $data['user_id'] = auth()->id();

        if ($request->hasFile('gambar')) {
            // Simpan file ke storage/app/public/kegiatan
            $path = $request->file('gambar')->store('kegiatan', 'public');
            $data['gambar'] = $path; // Simpan path relatif
        }

        Kegiatan::create($data);

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan');
    }

    public function show(Kegiatan $kegiatan)
    {
        $media = $kegiatan->media()->paginate(6);
        return view('admin.kegiatan.show', compact('kegiatan', 'media'));
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $request->validate([
            'nama_kegiatan' => 'required|max:255',
            'deskripsi'     => 'required',
            'tanggal'       => 'required|date',
            'waktu'         => 'required',
            'lokasi'        => 'required',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($kegiatan->gambar && Storage::disk('public')->exists($kegiatan->gambar)) {
                Storage::disk('public')->delete($kegiatan->gambar);
            }

            $path = $request->file('gambar')->store('kegiatan', 'public');
            $data['gambar'] = $path;
        }

        $kegiatan->update($data);

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        if ($kegiatan->gambar && Storage::disk('public')->exists($kegiatan->gambar)) {
            Storage::disk('public')->delete($kegiatan->gambar);
        }

        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus');
    }
    
    public function frontIndex()
    {
        $kegiatan = Kegiatan::where('tanggal', '>=', now()->format('Y-m-d'))
            ->orderBy('tanggal')
            ->paginate(6);
            
        $kegiatanLalu = Kegiatan::where('tanggal', '<', now()->format('Y-m-d'))
            ->latest('tanggal')
            ->take(3)
            ->get();
            
        return view('kegiatan.front-index', compact('kegiatan', 'kegiatanLalu'));
    }
    
    public function frontShow(Kegiatan $kegiatan)
    {
        $galeri = $kegiatan->media()->where('jenis', 'foto')->get();
        $video = $kegiatan->media()->where('jenis', 'video')->first();
        
        $kegiatanTerbaru = Kegiatan::where('id', '!=', $kegiatan->id)
            ->latest()
            ->take(3)
            ->get();
            
        return view('kegiatan.front-show', compact('kegiatan', 'galeri', 'video', 'kegiatanTerbaru'));
    }
}
