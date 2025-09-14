<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::with('kegiatan')->latest()->paginate(12);
        return view('admin.media.index', compact('media'));
    }

    public function create()
    {
        $kegiatan = Kegiatan::all();
        return view('admin.media.create', compact('kegiatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'jenis' => 'required|in:foto,video',
            'file' => 'required|file|mimes:jpg,jpeg,png,mp4,mov,avi,webp|max:10240',
            'deskripsi' => 'nullable',
            'kegiatan_id' => 'nullable|exists:kegiatans,id'
        ]);

        // Simpan file ke storage/app/public/media
        $path = $request->file('file')->store('media', 'public');

        Media::create([
            'judul' => $request->judul,
            'jenis' => $request->jenis,
            'file_path' => $path, // simpan path relatif
            'deskripsi' => $request->deskripsi,
            'kegiatan_id' => $request->kegiatan_id
        ]);

        return redirect()->route('admin.media.index')
            ->with('success', 'Media berhasil diupload');
    }

    public function show(Media $medium)
    {
        return view('admin.media.show', compact('medium'));
    }

    public function edit(Media $medium)
    {
        $kegiatanList = Kegiatan::all();
        return view('admin.media.edit', compact('medium', 'kegiatanList'));
    }

    public function update(Request $request, Media $medium)
    {
        $request->validate([
            'judul' => 'required',
            'jenis' => 'required|in:foto,video',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi,webp|max:10240',
            'deskripsi' => 'nullable',
            'kegiatan_id' => 'nullable|exists:kegiatans,id'
        ]);

        $data = $request->except('file');

        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($medium->file_path && Storage::disk('public')->exists($medium->file_path)) {
                Storage::disk('public')->delete($medium->file_path);
            }

            // Simpan file baru
            $data['file_path'] = $request->file('file')->store('media', 'public');
        }

        $medium->update($data);

        return redirect()->route('admin.media.index')
            ->with('success', 'Media berhasil diperbarui');
    }

    public function destroy(Media $medium)
    {
        if ($medium->file_path && Storage::disk('public')->exists($medium->file_path)) {
            Storage::disk('public')->delete($medium->file_path);
        }

        $medium->delete();

        return redirect()->route('admin.media.index')
            ->with('success', 'Media berhasil dihapus');
    }
    
    public function galeri()
    {
        $foto = Media::where('jenis', 'foto')->latest()->paginate(12);
        $video = Media::where('jenis', 'video')->latest()->take(4)->get();
        
        return view('media.galeri', compact('foto', 'video'));
    }
}
