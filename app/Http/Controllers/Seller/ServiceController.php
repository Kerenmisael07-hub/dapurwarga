<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Rules\GambarUpload;
use App\Support\HandlesSquareImages;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use HandlesSquareImages;

    public function index()
    {
        return view('seller.services.index', [
            'services' => auth()->user()->services()->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('seller.services.form', ['service' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->storeSquareImage($request->file('foto'), 'uploads/layanan', 1000);
        }

        Service::create($data);

        return redirect()->route('seller.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        $this->authorizeService($service);

        return view('seller.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $this->authorizeService($service);

        $data = $this->validated($request);
        unset($data['foto']);

        $oldPhoto = $service->getRawOriginal('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->storeSquareImage($request->file('foto'), 'uploads/layanan', 1000);
        }

        $service->update($data);

        if ($request->hasFile('foto') && $oldPhoto && $oldPhoto !== $service->getRawOriginal('foto')) {
            $this->deleteStoredImage($oldPhoto);
        }

        return redirect()->route('seller.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $this->authorizeService($service);
        $this->deleteStoredImage($service->getRawOriginal('foto'));
        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    private function authorizeService(Service $service): void
    {
        abort_unless($service->user_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
            'available' => ['nullable', 'boolean'],
            'foto' => ['nullable', new GambarUpload],
        ]);

        unset($data['available']);
        $data['price'] = (int) ($data['price'] ?? 0);
        $data['status'] = $request->boolean('available') ? 'tersedia' : 'sibuk';

        return $data;
    }
}
