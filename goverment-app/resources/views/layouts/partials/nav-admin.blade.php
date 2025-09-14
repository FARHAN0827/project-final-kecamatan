<x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
    Dashboard Admin
</x-nav-link>

<x-nav-link :href="route('admin.kegiatan.index')" :active="request()->routeIs('kegiatan.*')">
    Kelola Kegiatan
</x-nav-link>

<x-nav-link :href="route('admin.media.index')" :active="request()->routeIs('media.*')">
    Kelola Media
</x-nav-link>

<x-nav-link :href="route('admin.berita.index')" :active="request()->routeIs('berita.*')">
    Kelola Berita
</x-nav-link>

<x-nav-link :href="route('admin.pages.index')" :active="request()->routeIs('pages.*')">
    Kelola Halaman
</x-nav-link>

<x-nav-link :href="route('admin.faq.index')" :active="request()->routeIs('faq.*')">
    Kelola FAQ
</x-nav-link>

{{-- <x-nav-link :href="route('admin.setting.index')" :active="request()->routeIs('setting.*')">
    Pengaturan
</x-nav-link> --}}

<x-nav-link :href="route('admin.struktur.index')" :active="request()->routeIs('struktur.*')">
    Struktur Anggota
</x-nav-link>

<x-nav-link :href="route('admin.dokumen.index')" :active="request()->routeIs('dokumen.*')">
    Kelola Dokumen
</x-nav-link>




