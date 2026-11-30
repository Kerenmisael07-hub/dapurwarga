<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DapurWarga')</title>
    <script>
        (() => {
            const storedTheme = localStorage.getItem('dapurwarga-theme');
            if (storedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-primary-fixed": "#181445",
                        "secondary-container": "#6bff8f",
                        "on-tertiary": "#ffffff",
                        "surface-container-high": "#e6e8ea",
                        "primary-container": "#1e1b4b",
                        "on-error-container": "#93000a",
                        "surface-container-highest": "#e0e3e5",
                        "primary": "#070235",
                        "on-background": "#191c1e",
                        "inverse-primary": "#c4c1fb",
                        "tertiary-fixed-dim": "#b7c8e1",
                        "error": "#ba1a1a",
                        "surface-tint": "#5b598c",
                        "on-secondary-container": "#007432",
                        "surface-variant": "#e0e3e5",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-fixed": "#002109",
                        "primary-fixed": "#e3dfff",
                        "secondary": "#006e2f",
                        "outline-variant": "#c8c5d0",
                        "on-primary-fixed-variant": "#444173",
                        "on-surface": "#191c1e",
                        "inverse-on-surface": "#eff1f3",
                        "on-primary": "#ffffff",
                        "surface-dim": "#d8dadc",
                        "on-secondary-fixed-variant": "#005321",
                        "outline": "#787680",
                        "on-tertiary-fixed": "#0b1c30",
                        "on-tertiary-fixed-variant": "#38485d",
                        "inverse-surface": "#2d3133",
                        "on-tertiary-container": "#7a8aa2",
                        "background": "#f7f9fb",
                        "surface-bright": "#f7f9fb",
                        "on-surface-variant": "#47464f",
                        "surface-container-low": "#f2f4f6",
                        "on-secondary": "#ffffff",
                        "secondary-fixed-dim": "#4ae176",
                        "secondary-fixed": "#6bff8f",
                        "on-error": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface": "#f7f9fb",
                        "tertiary-fixed": "#d3e4fe",
                        "tertiary": "#000c1d",
                        "tertiary-container": "#122336",
                        "surface-container": "#eceef0",
                        "primary-fixed-dim": "#c4c1fb",
                        "on-primary-container": "#8683ba"
                    },
                    borderRadius: {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    spacing: {
                        "container-max": "1280px",
                        "stack-md": "16px",
                        "stack-lg": "32px",
                        "section-gap": "64px",
                        "stack-sm": "8px",
                        "gutter": "24px",
                        "margin-mobile": "16px"
                    },
                    fontFamily: {
                        "headline-lg-mobile": ["Inter"],
                        "body-md": ["Inter"],
                        "caption": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-lg": ["Inter"],
                        "display-lg": ["Inter"],
                        "headline-md": ["Inter"],
                        "label-md": ["Inter"]
                    },
                    fontSize: {
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "caption": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "30px",
                            "fontWeight": "400"
                        }],
                        "display-lg": ["48px", {
                            "lineHeight": "56px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "800"
                        }],
                        "headline-md": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "700"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "600"
                        }]
                    }
                }
            }
        };
    </script>
    <style>
        .backdrop-blur-nav {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .nav-link {
            position: relative;
            padding-bottom: 2px;
            transition: color 0.2s ease, transform 0.15s ease;
        }
        .nav-link:hover {
            color: #070235;
        }
        .nav-link:active {
            transform: scale(0.94);
        }
        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            height: 2px;
            width: 100%;
            background: #070235;
            border-radius: 9999px;
            transform: scaleX(0);
            transform-origin: right center;
            transition: transform 0.25s ease;
        }
        .nav-link:hover::after,
        .nav-link-active::after {
            transform: scaleX(1);
            transform-origin: left center;
        }
        .press-anim {
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }
        .press-anim:active {
            transform: scale(0.94);
        }
        .lift-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .lift-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 27, 75, 0.05);
        }
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        html.dark body {
            background-color: #0f172a;
            color: #e2e8f0;
        }
        html.dark main {
            background-color: transparent;
        }
        html.dark .site-header,
        html.dark #mobileMenu {
            background-color: rgba(15, 23, 42, 0.96);
            border-color: #334155;
        }
        html.dark .site-header .text-primary,
        html.dark .site-header .text-on-surface,
        html.dark .site-header .text-on-surface-variant,
        html.dark .site-header a,
        html.dark #mobileMenu a,
        html.dark #mobileMenu button {
            color: #e2e8f0;
        }
        html.dark .site-header .nav-link-active,
        html.dark .site-header .nav-link:hover,
        html.dark #mobileMenu a:hover,
        html.dark #mobileMenu button:hover {
            color: #c4b5fd;
        }
        html.dark .site-header .border-outline-variant,
        html.dark #mobileMenu .border-outline-variant {
            border-color: #64748b;
        }
        html.dark .site-header .hover\:bg-gray-100:hover,
        html.dark .site-header .hover\:bg-surface-container-high:hover {
            background-color: #334155;
        }
        html.dark .bg-white { background-color: #1e293b; }
        html.dark .bg-slate-50 { background-color: #172033; }
        html.dark .bg-slate-100 { background-color: #243044; }
        html.dark .bg-surface,
        html.dark .bg-surface-container-lowest { background-color: #1e293b; }
        html.dark .bg-surface-container-low { background-color: #172033; }
        html.dark .bg-surface-container,
        html.dark .bg-surface-container-high { background-color: #243044; }
        html.dark .text-slate-950,
        html.dark .text-slate-900,
        html.dark .text-slate-800 { color: #f8fafc; }
        html.dark .text-slate-700,
        html.dark .text-slate-600,
        html.dark .text-slate-500,
        html.dark .text-slate-400,
        html.dark .text-on-surface-variant { color: #cbd5e1; }
        html.dark .text-on-surface { color: #e2e8f0; }
        html.dark .text-primary { color: #f8fafc; }
        html.dark .border-slate-200,
        html.dark .border-slate-300,
        html.dark .border-outline-variant { border-color: #475569; }
        html.dark .border-slate-100 { border-color: #334155; }
        html.dark .hover\:bg-gray-100:hover,
        html.dark .hover\:bg-surface-container-high:hover { background-color: #334155; }
        html.dark .nav-link:hover { color: #c4c1fb; }
        html.dark .nav-link::after { background: #c4c1fb; }
        html.dark .bg-amber-100 { background-color: #713f12; }
        html.dark .text-amber-900 { color: #fef3c7; }
    </style>
</head>
<body class="bg-surface text-on-surface antialiased font-body-md min-h-screen flex flex-col">
    @include('partials.header', ['active' => $active ?? 'beranda'])

    <main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        @yield('content')
    </main>
    <script>
        (() => {
            const menu = document.getElementById('mobileMenu');
            const menuBackdrop = document.getElementById('mobileMenuBackdrop');
            const menuToggle = document.querySelector('[data-mobile-menu-toggle]');
            const menuCloseButtons = document.querySelectorAll('[data-mobile-menu-close]');
            const setMobileMenu = (open) => {
                if (!menu || !menuBackdrop || !menuToggle) return;

                menu.classList.toggle('-translate-x-full', !open);
                menu.classList.toggle('translate-x-0', open);
                menuBackdrop.classList.toggle('hidden', !open);
                menu.setAttribute('aria-hidden', String(!open));
                menuToggle.setAttribute('aria-expanded', String(open));
                menuToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
                document.body.classList.toggle('overflow-hidden', open);
            };

            menuToggle?.addEventListener('click', () => {
                setMobileMenu(menu?.getAttribute('aria-hidden') === 'true');
            });
            menuCloseButtons.forEach((button) => {
                button.addEventListener('click', () => setMobileMenu(false));
            });
            menu?.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => setMobileMenu(false));
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') setMobileMenu(false);
            });

            const toggles = document.querySelectorAll('[data-theme-toggle]');
            const icons = document.querySelectorAll('[data-theme-icon]');
            const labels = document.querySelectorAll('[data-theme-label]');
            const isDark = () => document.documentElement.classList.contains('dark');
            const updateThemeControls = () => {
                const dark = isDark();
                toggles.forEach((toggle) => {
                    toggle.setAttribute('aria-pressed', String(dark));
                    toggle.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
                });
                icons.forEach((item) => { item.textContent = dark ? 'light_mode' : 'dark_mode'; });
                labels.forEach((label) => { label.textContent = dark ? 'Mode terang' : 'Mode gelap'; });
            };
            toggles.forEach((toggle) => {
                toggle.addEventListener('click', () => {
                    const dark = !isDark();
                    document.documentElement.classList.toggle('dark', dark);
                    localStorage.setItem('dapurwarga-theme', dark ? 'dark' : 'light');
                    updateThemeControls();
                });
            });
            updateThemeControls();
        })();
    </script>
</body>
</html>