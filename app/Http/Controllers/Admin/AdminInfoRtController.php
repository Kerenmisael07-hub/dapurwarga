<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RtContent;
use App\Models\RtGallery;
use App\Rules\GambarUpload;
use App\Support\HandlesSquareImages;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminInfoRtController extends Controller
{
    use HandlesSquareImages;

    private const CATEGORIES = ['Pengumuman', 'Kegiatan', 'Keamanan', 'Kebersihan', 'Kesehatan', 'Administrasi', 'Layanan Warga', 'Darurat', 'Lainnya'];

    public function index(Request $request)
    {
        $contents = RtContent::with(['author', 'updatedBy'])
            ->when($request->filled('search'), fn ($query) => $query->where('title', 'like', '%'.$request->string('search').'%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.info-rt.index', [
            'contents' => $contents,
            'categories' => self::CATEGORIES,
            'filters' => $request->only(['search', 'category', 'status']),
        ]);
    }

    public function gallery()
    {
        return view('admin.info-rt.gallery', [
            'gallery' => RtGallery::latest()->paginate(12),
        ]);
    }

    public function storeGallery(Request $request)
    {
        $request->validate([
            'image_upload' => ['required', new GambarUpload],
        ]);

        RtGallery::create([
            'image' => $this->storeSquareImage($request->file('image_upload'), 'uploads/info-rt/gallery', 1000),
        ]);

        return redirect()->route('admin.info-rt.gallery.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroyGallery(RtGallery $gallery)
    {
        $this->deleteStoredImage($gallery->getRawOriginal('image'));
        $gallery->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    public function create()
    {
        return view('admin.info-rt.form', ['content' => null, 'categories' => self::CATEGORIES]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['author_id'] = auth()->id();
        $data['updated_by'] = auth()->id();
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        $data['image'] = $this->storeImage($request);
        unset($data['image_upload']);

        RtContent::create($data);

        return redirect()->route('admin.info-rt.index')->with('success', 'Informasi RT berhasil dibuat.');
    }

    public function edit(RtContent $rtContent)
    {
        return view('admin.info-rt.form', ['content' => $rtContent, 'categories' => self::CATEGORIES]);
    }

    public function update(Request $request, RtContent $rtContent)
    {
        $data = $this->validated($request);
        if ($rtContent->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $rtContent->id);
        }
        $data['updated_by'] = auth()->id();
        $data['published_at'] = $data['status'] === 'published'
            ? ($rtContent->published_at ?? now())
            : null;

        $image = $this->storeImage($request);
        if ($image) {
            $this->deleteStoredImage($rtContent->getRawOriginal('image'));
            $data['image'] = $image;
        }
        unset($data['image_upload']);
        $rtContent->update($data);

        return redirect()->route('admin.info-rt.index')->with('success', 'Informasi RT berhasil diperbarui.');
    }

    public function toggle(RtContent $rtContent)
    {
        $status = $rtContent->status === 'published' ? 'draft' : 'published';
        $rtContent->update([
            'status' => $status,
            'published_at' => $status === 'published' ? ($rtContent->published_at ?? now()) : null,
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success', $status === 'published' ? 'Informasi RT dipublikasikan.' : 'Informasi RT dikembalikan ke draft.');
    }

    public function destroy(RtContent $rtContent)
    {
        $this->deleteStoredImage($rtContent->getRawOriginal('image'));
        $rtContent->delete();

        return back()->with('success', 'Informasi RT berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100', 'in:'.implode(',', self::CATEGORIES)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'is_pinned' => ['nullable', 'boolean'],
            'image_upload' => ['nullable', new GambarUpload],
        ]) + ['is_pinned' => $request->boolean('is_pinned')];
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title) ?: 'info-rt';
        $candidate = $slug;
        $counter = 2;

        while (RtContent::where('slug', $candidate)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $slug.'-'.$counter++;
        }

        return $candidate;
    }

    private function storeImage(Request $request): ?string
    {
        return $request->hasFile('image_upload')
            ? $this->storeSquareImage($request->file('image_upload'), 'uploads/info-rt')
            : null;
    }
}
