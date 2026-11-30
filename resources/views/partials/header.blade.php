<header class="site-header sticky top-0 z-50 border-b border-outline-variant bg-surface/95 backdrop-blur-nav">
    <div class="mx-auto flex w-full max-w-container-max items-center justify-between px-margin-mobile py-4 md:px-gutter">
        <a class="nav-link flex items-center text-xl font-bold text-primary" href="{{ url('/') }}">DapurWarga</a>

        <nav class="hidden items-center gap-7 md:flex">
            <a href="{{ url('/') }}" class="nav-link font-semibold {{ ($active ?? 'beranda') === 'beranda' ? 'nav-link-active text-primary' : 'text-on-surface-variant' }}">Beranda</a>
            <a href="{{ url('/jadwal-kuliner') }}" class="nav-link font-semibold {{ ($active ?? 'beranda') === 'jadwal-kuliner' ? 'nav-link-active text-primary' : 'text-on-surface-variant' }}">Jadwal Kuliner</a>
            <a href="{{ url('/layanan') }}" class="nav-link font-semibold {{ ($active ?? 'beranda') === 'layanan' ? 'nav-link-active text-primary' : 'text-on-surface-variant' }}">Layanan</a>
            <a href="{{ url('/info-rt') }}" class="nav-link font-semibold {{ ($active ?? 'beranda') === 'info-rt' ? 'nav-link-active text-primary' : 'text-on-surface-variant' }}">Info RT</a>
        </nav>

        <div class="flex items-center gap-4">
            <a href="{{ route('search') }}" aria-label="Cari" class="press-anim flex items-center text-on-surface transition-colors hover:text-primary">
                <span class="material-symbols-outlined">search</span>
            </a>

            <div class="hidden items-center gap-3 md:flex">
                <button type="button" data-theme-toggle class="press-anim inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant text-on-surface transition-colors hover:bg-surface-container-high" aria-label="Aktifkan mode gelap" aria-pressed="false">
                    <span class="material-symbols-outlined text-[20px]" data-theme-icon>dark_mode</span>
                </button>
                <a href="{{ route('login') }}" class="press-anim rounded border border-outline-variant px-4 py-2 font-semibold transition-colors hover:bg-gray-100">Login</a>
            </div>

            <button type="button" aria-label="Buka menu" aria-controls="mobileMenu" aria-expanded="false" data-mobile-menu-toggle class="press-anim text-on-surface md:hidden">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>
</header>

<div id="mobileMenuBackdrop" class="fixed inset-0 z-[60] hidden bg-slate-950/50 md:hidden" data-mobile-menu-close></div>
<aside id="mobileMenu" class="fixed inset-y-0 left-0 z-[70] flex w-[min(84vw,320px)] -translate-x-full flex-col border-r border-outline-variant bg-surface shadow-2xl transition-transform duration-300 ease-out md:hidden" aria-hidden="true">
    <div class="flex items-center justify-between border-b border-outline-variant px-5 py-4">
        <span class="text-lg font-bold text-primary">Menu</span>
        <button type="button" aria-label="Tutup menu" data-mobile-menu-close class="press-anim flex h-10 w-10 items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-high hover:text-primary">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <nav class="flex flex-1 flex-col gap-1 overflow-y-auto p-4">
        <a href="{{ url('/') }}" class="nav-link rounded-lg px-3 py-3 font-semibold {{ ($active ?? 'beranda') === 'beranda' ? 'nav-link-active bg-primary/10 text-primary' : 'text-on-surface-variant' }}">Beranda</a>
        <a href="{{ url('/jadwal-kuliner') }}" class="nav-link rounded-lg px-3 py-3 font-semibold {{ ($active ?? 'beranda') === 'jadwal-kuliner' ? 'nav-link-active bg-primary/10 text-primary' : 'text-on-surface-variant' }}">Jadwal Kuliner</a>
        <a href="{{ url('/layanan') }}" class="nav-link rounded-lg px-3 py-3 font-semibold {{ ($active ?? 'beranda') === 'layanan' ? 'nav-link-active bg-primary/10 text-primary' : 'text-on-surface-variant' }}">Layanan</a>
        <a href="{{ url('/info-rt') }}" class="nav-link rounded-lg px-3 py-3 font-semibold {{ ($active ?? 'beranda') === 'info-rt' ? 'nav-link-active bg-primary/10 text-primary' : 'text-on-surface-variant' }}">Info RT</a>

        <div class="my-3 border-t border-outline-variant"></div>

        <a href="{{ route('login') }}" class="press-anim flex items-center gap-3 rounded-lg bg-primary px-3 py-3 font-semibold text-on-primary hover:opacity-90">
            <span class="material-symbols-outlined text-[20px]">login</span>
            Login
        </a>
        <button type="button" data-theme-toggle class="press-anim mt-1 flex items-center gap-3 rounded-lg px-3 py-3 text-left text-on-surface-variant hover:bg-surface-container-high hover:text-primary" aria-label="Aktifkan mode gelap" aria-pressed="false">
            <span class="material-symbols-outlined text-[20px]" data-theme-icon>dark_mode</span>
            <span data-theme-label>Mode gelap</span>
        </button>
    </nav>
</aside>
