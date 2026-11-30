<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuLike;
use App\Models\RtContact;
use App\Models\RtContent;
use App\Models\RtGallery;
use App\Models\RtSetting;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->query('sort') === 'terbaru' ? 'terbaru' : 'populer';

        $menus = $this->menuQuery()
            ->inRandomOrder()
            ->take(6)
            ->get();

        // Rekomendasi ikut diacak agar seller yang tampil tidak monoton.
        $topMenus = $this->menuQuery()
            ->has('likes')
            ->inRandomOrder()
            ->take(3)
            ->get();

        $featuredMenu = $topMenus->first() ?? $menus->first();

        $likedIds = MenuLike::likedMenuIds(
            $menus->pluck('id')->merge($topMenus->pluck('id'))->merge([$featuredMenu?->id])
        );

        $recommendedIds = $topMenus->pluck('id')->map(fn ($id) => (int) $id)->all();

        return view('welcome', [
            'menus' => $menus,
            'topMenus' => $topMenus,
            'featuredMenu' => $featuredMenu,
            'topSellers' => $this->topSellers(),
            'likedIds' => $likedIds,
            'recommendedIds' => $recommendedIds,
            'sort' => $sort,
            'totalLikes' => MenuLike::query()->count(),
        ]);
    }

    public function jadwalKuliner(Request $request)
    {
        $category = $request->query('category');
        $day = $request->query('day', 'SEN');
        $sort = $request->query('sort') === 'terbaru' ? 'terbaru' : 'populer';

        $menus = $this->menuQuery()
            ->when($category, fn (Builder $query) => $query->where('category', $category))
            ->when($day, fn (Builder $query) => $query->whereJsonContains('days', $day))
            ->inRandomOrder()
            ->get();

        $likedIds = MenuLike::likedMenuIds($menus->pluck('id'));

        return view('jadwal-kuliner', [
            'active' => 'jadwal-kuliner',
            'menus' => $menus,
            'topSellers' => $this->topSellers(),
            'likedIds' => $likedIds,
            'selectedCategory' => $category,
            'selectedDay' => $day,
            'sort' => $sort,
        ]);
    }

    public function layanan()
    {
        return view('layanan.index', [
            'active' => 'layanan',
            'services' => Service::with('provider')
                ->where('available', true)
                ->whereHas('provider', fn (Builder $query) => $query->where('is_active', true))
                ->latest()
                ->get(),
        ]);
    }

    public function infoRt()
    {
        return view('info-rt', [
            'active' => 'info-rt',
            'contents' => RtContent::published()
                ->orderByDesc('is_pinned')
                ->orderByDesc('published_at')
                ->paginate(6),
            'settings' => RtSetting::query()->pluck('value', 'key'),
            'contacts' => RtContact::latest()->limit(6)->get(),
            'gallery' => RtGallery::latest()->limit(6)->get(),
        ]);
    }

    public function infoRtDetail(RtContent $rtContent)
    {
        abort_unless($rtContent->status === 'published' && (! $rtContent->published_at || $rtContent->published_at->isPast()), 404);

        return view('info-rt-detail', ['content' => $rtContent, 'active' => 'info-rt']);
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        return view('search', [
            'query' => $query,
            'menus' => $query === '' ? collect() : $this->menuQuery()
                ->where(function (Builder $builder) use ($query) {
                    $builder->where('name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->orWhere('category', 'like', "%{$query}%");
                })
                ->take(12)
                ->get(),
            'services' => $query === '' ? collect() : Service::with('provider')
                ->where('available', true)
                ->where(function (Builder $builder) use ($query) {
                    $builder->where('name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->orWhere('category', 'like', "%{$query}%");
                })
                ->take(12)
                ->get(),
            'contents' => $query === '' ? collect() : RtContent::published()
                ->where(function (Builder $builder) use ($query) {
                    $builder->where('title', 'like', "%{$query}%")
                        ->orWhere('excerpt', 'like', "%{$query}%")
                        ->orWhere('content', 'like', "%{$query}%")
                        ->orWhere('category', 'like', "%{$query}%");
                })
                ->latest('published_at')
                ->take(12)
                ->get(),
        ]);
    }

    private function menuQuery(): Builder
    {
        return Menu::with('seller')
            ->withCount('likes')
            ->where('available', true);
    }

    private function topSellers()
    {
        return User::where('role', 'seller')
            ->where('lapak_buka', true)
            ->withCount('menus')
            ->addSelect([
                'likes_total' => MenuLike::query()
                    ->selectRaw('count(*)')
                    ->join('menus', 'menus.id', '=', 'menu_likes.menu_id')
                    ->whereColumn('menus.user_id', 'users.id'),
            ])
            ->inRandomOrder()
            ->take(3)
            ->get();
    }
}
