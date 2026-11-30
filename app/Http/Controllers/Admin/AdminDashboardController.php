<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\RtContent;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', $this->adminStats());
    }

    public function superadmin()
    {
        return view('superadmin.dashboard', $this->superadminStats());
    }

    private function adminStats(): array
    {
        return [
            'todayOrderCount' => Order::whereDate('created_at', Carbon::today())->count(),
            'pendingOrderCount' => Order::whereIn('status', [Order::STATUS_BARU, Order::STATUS_DIPROSES])->count(),
            'completedOrderCount' => Order::where('status', Order::STATUS_SELESAI)->count(),
            'activeMenuCount' => Menu::where('available', true)->count(),
            'activeServiceCount' => Service::where('status', 'tersedia')->count(),
            'activeSellerCount' => User::where('role', 'seller')->where('is_active', true)->count(),
            'recentOrders' => Order::with('seller')->latest()->limit(6)->get(),
            'orderStatuses' => collect(Order::statuses())
                ->mapWithKeys(fn (string $label, string $status) => [$status => Order::where('status', $status)->count()])
                ->all(),
            'recentMenus' => Menu::with('seller')->latest()->limit(4)->get(),
            'recentServices' => Service::with('provider')->latest()->limit(4)->get(),
            'recentSellers' => User::where('role', 'seller')->latest()->limit(5)->get(),
            'rtPublishedCount' => RtContent::where('status', 'published')->count(),
            'rtDraftCount' => RtContent::where('status', 'draft')->count(),
            'recentRtContents' => RtContent::latest()->limit(3)->get(),
        ];
    }

    private function superadminStats(): array
    {
        return [
            'userCount' => User::count(),
            'adminCount' => User::where('role', 'admin')->count(),
            'superadminCount' => User::where('role', 'superadmin')->count(),
            'sellerCount' => User::where('role', 'seller')->count(),
            'menuCount' => Menu::count(),
            'serviceCount' => Service::count(),
            'orderCount' => Order::count(),
            'activeUserCount' => User::where('is_active', true)->count(),
            'inactiveUserCount' => User::where('is_active', false)->count(),
            'roleCounts' => [
                'superadmin' => User::where('role', 'superadmin')->count(),
                'admin' => User::where('role', 'admin')->count(),
                'seller' => User::where('role', 'seller')->count(),
            ],
            'recentUsers' => User::latest()->limit(7)->get(),
            'recentAdmins' => User::whereIn('role', ['admin', 'superadmin'])->latest()->limit(5)->get(),
            'recentlyDisabled' => User::where('is_active', false)->latest('updated_at')->limit(5)->get(),
            'recentActivity' => User::latest('updated_at')->limit(6)->get(),
            'rtContentCount' => RtContent::count(),
            'rtPublishedCount' => RtContent::where('status', 'published')->count(),
            'rtDraftCount' => RtContent::where('status', 'draft')->count(),
            'rtArchivedCount' => RtContent::where('status', 'archived')->count(),
            'recentRtContents' => RtContent::latest('updated_at')->limit(4)->get(),
        ];
    }
}
