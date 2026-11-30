<!DOCTYPE html>
<html lang="id">
<head>
    @include('seller.partials.head', ['title' => $service ? 'Edit Layanan' : 'Tambah Layanan'])
</head>
<body class="bg-surface text-on-surface h-screen flex overflow-hidden">
@include('seller.partials.sidebar', ['active' => 'layanan'])
<main class="flex-1 flex flex-col h-full overflow-hidden bg-background">
    @include('seller.partials.nav', ['active' => 'layanan'])
    <div class="flex-1 overflow-y-auto p-margin-mobile md:p-gutter">
        <div class="max-w-3xl mx-auto space-y-stack-lg pb-section-gap">
            <div>
                <a href="{{ route('seller.services.index') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary flex items-center gap-1 mb-4">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali ke Layanan
                </a>
                <h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary">{{ $service ? 'Edit Layanan' : 'Tambah Layanan' }}</h1>
            </div>

            @if ($errors->any())
                <div class="bg-error-container text-on-error-container rounded-lg p-4">
                    <ul class="list-disc list-inside font-caption text-caption">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $service ? route('seller.services.update', $service) : route('seller.services.store') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
                @csrf
                @if ($service) @method('PUT') @endif
                <div>
                    <label for="name" class="font-label-md text-label-md">Nama Layanan</label>
                    <input id="name" name="name" required value="{{ old('name', $service?->name) }}" class="mt-2 w-full rounded-lg border border-outline-variant px-4 py-2.5">
                </div>
                <div>
                    <label for="category" class="font-label-md text-label-md">Kategori</label>
                    <input id="category" name="category" required value="{{ old('category', $service?->category) }}" placeholder="Contoh: Perbaikan Rumah" class="mt-2 w-full rounded-lg border border-outline-variant px-4 py-2.5">
                </div>
                <div>
                    <label for="price" class="font-label-md text-label-md">Tarif</label>
                    <input id="price" name="price" type="number" min="0" value="{{ old('price', $service?->price) }}" placeholder="Contoh: 75000" class="mt-2 w-full rounded-lg border border-outline-variant px-4 py-2.5">
                </div>
                <div>
                    <label for="description" class="font-label-md text-label-md">Deskripsi</label>
                    <textarea id="description" name="description" rows="5" class="mt-2 w-full rounded-lg border border-outline-variant px-4 py-2.5">{{ old('description', $service?->description) }}</textarea>
                </div>
                <label class="flex items-center gap-3 font-label-md text-label-md">
                    <input type="checkbox" name="available" value="1" {{ old('available', $service?->available ?? true) ? 'checked' : '' }}>
                    Layanan aktif dan dapat ditawarkan
                </label>
                <button class="bg-primary text-on-primary px-5 py-3 rounded-lg font-label-md text-label-md">{{ $service ? 'Simpan Perubahan' : 'Tambah Layanan' }}</button>
            </form>
        </div>
    </div>
</main>
</body>
</html>
