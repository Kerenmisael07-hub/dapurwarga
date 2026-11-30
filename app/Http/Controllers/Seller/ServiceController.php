<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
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
        $service->update($this->validated($request));

        return redirect()->route('seller.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $this->authorizeService($service);
        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    private function authorizeService(Service $service): void
    {
        abort_unless($service->user_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['nullable', 'string', 'max:100'],
            'available' => ['nullable', 'boolean'],
        ]);
    }
}
