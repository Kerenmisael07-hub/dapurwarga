<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    public function menus()
    {
        return view('admin.menus.index', ['menus' => Menu::with('seller')->latest()->paginate(15)]);
    }

    public function toggleMenu(Menu $menu)
    {
        $menu->update(['available' => ! $menu->available]);

        return back()->with('success', 'Status menu berhasil diperbarui.');
    }

    public function destroyMenu(Menu $menu)
    {
        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    public function services()
    {
        return view('admin.services.index', ['services' => Service::with('provider')->latest()->paginate(15)]);
    }

    public function toggleService(Service $service)
    {
        $available = ! $service->available;
        $service->update([
            'available' => $available,
            'status' => $available ? 'tersedia' : 'sibuk',
        ]);

        return back()->with('success', 'Status layanan berhasil diperbarui.');
    }

    public function destroyService(Service $service)
    {
        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    public function orders()
    {
        return view('admin.orders.index', ['orders' => Order::with('seller')->latest()->paginate(15)]);
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', 'in:baru,diproses,selesai,dibatalkan']]);
        $order->update($data);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
