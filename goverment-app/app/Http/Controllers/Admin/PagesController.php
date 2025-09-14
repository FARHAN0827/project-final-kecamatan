<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PagesController extends Controller
{
     public function index()
    {
        $pages = Page::latest()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'konten' => 'required',
            'gambar'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        Page::create([
            'judul'   => $request->judul,
            'slug'    => Str::slug($request->judul),
            'konten' => $request->konten,
            'gambar'  => $request->hasFile('gambar') ? $request->file('gambar')->store('pages', 'public') : null,
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil dibuat.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'konten' => 'required',
            'gambar'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $page->update([
            'title'   => $request->judul,
            'slug'    => Str::slug($request->judul),
            'konten' => $request->konten,
            'gambar'  => $request->hasFile('gambar') ? $request->file('gambar')->store('pages', 'public') : $page->gambar,
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil dihapus.');
    }
}
