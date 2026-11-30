@extends('admin.layout')

@section('content')
<div class="mb-5 flex flex-wrap justify-between gap-3">
    <p class="text-sm text-on-surface-variant">Kelola statistik lingkungan, pengumuman, kontak penting, dan galeri warga.</p>
    <a href="{{ route('admin.info-rt.index') }}" class="rounded-lg border border-outline-variant px-4 py-2 text-sm font-semibold">Kelola berita RT</a>
</div>

<section class="mb-6 rounded-2xl border border-outline-variant bg-surface-container-lowest p-5">
    <h2 class="mb-4 text-lg font-bold text-primary">Statistik lingkungan</h2>
    <form method="POST" action="{{ route('admin.info-rt.community.settings.update') }}" class="grid gap-3 sm:grid-cols-2">
        @csrf
        @foreach (['status_text' => 'Status lingkungan', 'lapak_aktif' => 'Lapak aktif', 'total_warga' => 'Total warga', 'kegiatan_bulan_ini' => 'Kegiatan bulan ini'] as $key => $label)
            <label class="text-sm">{{ $label }}<input name="{{ $key }}" value="{{ $settings[$key] ?? '' }}" class="mt-1 w-full rounded-lg border border-outline-variant px-3 py-2"></label>
        @endforeach
        <button class="w-fit rounded-lg bg-primary px-4 py-2 font-semibold text-on-primary">Simpan statistik</button>
    </form>
</section>

<section class="mb-6 rounded-2xl border border-outline-variant bg-surface-container-lowest p-5">
    <h2 class="mb-4 text-lg font-bold text-primary">Pengumuman</h2>
    <form method="POST" action="{{ route('admin.info-rt.community.announcements.store') }}" class="mb-5 grid gap-3 sm:grid-cols-2">
        @csrf
        <input name="title" required placeholder="Judul" class="rounded-lg border border-outline-variant px-3 py-2">
        <input name="category" placeholder="Kategori" class="rounded-lg border border-outline-variant px-3 py-2">
        <input name="tanggal" type="date" class="rounded-lg border border-outline-variant px-3 py-2">
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_urgent" value="1"> Penting</label>
        <textarea name="body" placeholder="Isi pengumuman" class="rounded-lg border border-outline-variant px-3 py-2 sm:col-span-2"></textarea>
        <button class="w-fit rounded-lg bg-primary px-4 py-2 font-semibold text-on-primary">Tambah pengumuman</button>
    </form>
    @foreach ($announcements as $announcement)
        <div class="flex items-center justify-between gap-3 border-t border-outline-variant py-3">
            <div><p class="font-semibold">{{ $announcement->title }}</p><p class="text-xs text-on-surface-variant">{{ $announcement->category }} · {{ $announcement->tanggal?->format('d M Y') }}</p></div>
            <form method="POST" action="{{ route('admin.info-rt.community.announcements.destroy', $announcement) }}">@csrf @method('DELETE')<button class="text-sm text-error">Hapus</button></form>
        </div>
    @endforeach
    {{ $announcements->links() }}
</section>

<section class="mb-6 rounded-2xl border border-outline-variant bg-surface-container-lowest p-5">
    <h2 class="mb-4 text-lg font-bold text-primary">Kontak penting</h2>
    <form method="POST" action="{{ route('admin.info-rt.community.contacts.store') }}" class="mb-5 grid gap-3 sm:grid-cols-2">
        @csrf
        <input name="name" required placeholder="Nama" class="rounded-lg border border-outline-variant px-3 py-2">
        <input name="role" required placeholder="Jabatan" class="rounded-lg border border-outline-variant px-3 py-2">
        <input name="phone" placeholder="Nomor telepon" class="rounded-lg border border-outline-variant px-3 py-2">
        <input name="icon" placeholder="Ikon" class="rounded-lg border border-outline-variant px-3 py-2">
        <button class="w-fit rounded-lg bg-primary px-4 py-2 font-semibold text-on-primary">Tambah kontak</button>
    </form>
    @foreach ($contacts as $contact)
        <div class="flex items-center justify-between gap-3 border-t border-outline-variant py-3">
            <p>{{ $contact->name }} · {{ $contact->role }} {{ $contact->phone ? '· '.$contact->phone : '' }}</p>
            <form method="POST" action="{{ route('admin.info-rt.community.contacts.destroy', $contact) }}">@csrf @method('DELETE')<button class="text-sm text-error">Hapus</button></form>
        </div>
    @endforeach
    {{ $contacts->links() }}
</section>

<section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-5">
    <h2 class="mb-4 text-lg font-bold text-primary">Galeri kegiatan</h2>
    <form method="POST" action="{{ route('admin.info-rt.community.gallery.store') }}" class="mb-5 flex gap-3">
        @csrf
        <input name="image" type="url" required placeholder="URL gambar" class="min-w-0 flex-1 rounded-lg border border-outline-variant px-3 py-2">
        <button class="rounded-lg bg-primary px-4 py-2 font-semibold text-on-primary">Tambah</button>
    </form>
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ($gallery as $item)
            <div class="relative">
                <img src="{{ $item->image }}" alt="Galeri kegiatan RT" class="aspect-square w-full rounded-lg object-cover">
                <form method="POST" action="{{ route('admin.info-rt.community.gallery.destroy', $item) }}" class="absolute right-2 top-2">@csrf @method('DELETE')<button class="rounded bg-error px-2 py-1 text-xs text-on-error">Hapus</button></form>
            </div>
        @endforeach
    </div>
    {{ $gallery->links() }}
</section>
@endsection
