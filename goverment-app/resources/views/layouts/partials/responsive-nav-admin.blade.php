<x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
    Dashboard Admin
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.kartu-keluarga.index')" :active="request()->routeIs('kartu-keluarga.*')">
    Kelola Kartu Keluarga
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.warga.index')" :active="request()->routeIs('warga.*')">
    Kelola Warga
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.kegiatan.index')" :active="request()->routeIs('kegiatan.*')">
    Kelola Kegiatan
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.media.index')" :active="request()->routeIs('media.*')">
    Kelola Media
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.berita.index')" :active="request()->routeIs('berita.*')">
    Kelola Berita
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.pages.index')" :active="request()->routeIs('pages.*')">
    Kelola Halaman
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.faq.index')" :active="request()->routeIs('faq.*')">
    Kelola FAQ
</x-responsive-nav-link>

{{-- 
<x-responsive-nav-link :href="route('admin.setting.index')" :active="request()->routeIs('setting.*')">
    Pengaturan
</x-responsive-nav-link> --}}

<x-responsive-nav-link :href="route('admin.struktur.index')" :active="request()->routeIs('struktur.*')">
    Struktur Organisasi
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.dokumen.index')" :active="request()->routeIs('dokumen.*')">
    Kelola Dokumen
</x-responsive-nav-link>
