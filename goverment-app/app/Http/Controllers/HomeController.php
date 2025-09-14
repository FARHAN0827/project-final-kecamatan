<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\Media;
use App\Models\Berita;
use App\Models\Page;
use App\Models\StrukturOrganisasi;
use App\Models\Faq;

class HomeController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::latest()->take(3)->get();
        $medias = Media::latest()->take(3)->get();
        $beritas = Berita::latest()->take(5)->get();
        $pages = Page::latest()->take(6)->get();
        return view ('ui.homepage', compact('kegiatans', 'medias', 'beritas', 'pages'));
    }

    public function indexPegawai()
    {
        $pegawais = StrukturOrganisasi::all();
        return view('ui.pages.pegawai', compact('pegawais'));
    }

    public function indexFaq()
    {
        $faqs = Faq::all();
        return view('ui.pages.faq', compact('faqs'));
    }

    public function indexBerita()
    {
        $beritas = Berita::all();
        return view('ui.pages.berita' , compact('beritas'));
    }

     public function indexPage()
    {
        $pages = Page::all();
        return view('ui.pages.page' , compact('pages'));
    }

     public function indexKegiatan()
    {
        $kegiatans = Kegiatan::all();
        return view('ui.pages.kegiatan' , compact('kegiatans'));
    }

    public function detailBerita($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        $beritaTerbaru = Berita::latest()->take(5)->get();
        return view('ui.pages.detail.berita', compact('berita', 'beritaTerbaru'));
    }

    public function detailPage($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        return view('ui.pages.detail.page', compact('page'));
    }

    public function detailKegiatan($id)
    {
        $kegiatan = Kegiatan::with('media')->findOrFail($id);
        $kegiatanTerbaru = Kegiatan::latest()->take(3)->get();
        return view('ui.pages.detail.kegiatan', compact('kegiatan', 'kegiatanTerbaru'));
    }
}
