@extends('admin.layout')

@section('content')
<section class="mb-6 rounded-2xl border border-outline-variant bg-surface-container-lowest p-5 shadow-sm">
    <div class="mb-4">
        <h2 class="text-lg font-bold text-primary">Tambah foto kegiatan</h2>
        <p class="mt-1 text-sm text-on-surface-variant">Foto yang diunggah akan ditampilkan di galeri kegiatan pada halaman publik Info RT.</p>
    </div>
    <form method="POST" action="{{ route('admin.info-rt.gallery.store') }}" enctype="multipart/form-data" class="flex flex-col gap-3 sm:flex-row sm:items-center">
        @csrf
        <div class="min-w-0 flex-1">
            <label for="image_upload" class="mb-2 block text-sm font-semibold text-on-surface">Pilih foto</label>
            <input id="image_upload" name="image_upload" type="file" accept="image/*" required class="block w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-primary-container file:px-3 file:py-2 file:font-semibold file:text-on-primary-container">
            <p class="mt-2 text-xs text-on-surface-variant">Format gambar yang didukung, {{ \App\Rules\GambarUpload::infoUkuran() }}.</p>
        </div>
        <button type="submit" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-primary px-4 py-3 font-semibold text-on-primary">
            <span class="material-symbols-outlined text-[18px]">upload</span>Unggah Foto
        </button>
    </form>
</section>

<section>
    <div class="mb-4 flex items-end justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-primary">Foto galeri</h2>
            <p class="mt-1 text-sm text-on-surface-variant">{{ $gallery->total() }} foto tersimpan</p>
        </div>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($gallery as $photo)
            <article class="overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-lowest shadow-sm">
                <img src="{{ $photo->image }}" alt="Foto kegiatan warga" class="aspect-[4/3] w-full bg-surface-container object-cover">
                <div class="flex items-center justify-between gap-3 p-4">
                    <p class="text-sm text-on-surface-variant">{{ $photo->created_at?->format('d M Y') }}</p>
                    <form method="POST" action="{{ route('admin.info-rt.gallery.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini dari galeri?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-error px-3 py-2 text-xs font-bold text-error transition hover:bg-error hover:text-white">
                            <span class="material-symbols-outlined text-[16px]">delete</span>Hapus
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-outline-variant bg-surface-container-lowest px-5 py-12 text-center">
                <span class="material-symbols-outlined text-4xl text-on-surface-variant">photo_library</span>
                <p class="mt-2 font-semibold text-primary">Belum ada foto kegiatan.</p>
                <p class="mt-1 text-sm text-on-surface-variant">Unggah foto pertama untuk ditampilkan di Info RT.</p>
            </div>
        @endforelse
    </div>
    @if ($gallery->hasPages())
        <div class="mt-5">{{ $gallery->links() }}</div>
    @endif
</section>
@endsection
