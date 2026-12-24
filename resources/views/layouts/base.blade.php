<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kantongku') · Kantongku</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind via CDN agar proyek langsung jalan tanpa build step. Untuk produksi, pindahkan ke Vite. --}}
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#ecfdf8', 100: '#d1faee', 200: '#a6f3dd', 300: '#6de7c7', 400: '#34d3ab',
                            500: '#14b88f', 600: '#0a9577', 700: '#0a7761', 800: '#0c5f4f', 900: '#0b3d36', 950: '#04211e',
                        },
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(15,23,42,.04), 0 8px 24px -12px rgba(15,23,42,.10)',
                        glow: '0 20px 50px -20px rgba(10,149,119,.55)',
                    },
                },
            },
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        body { font-feature-settings: "tnum" 1, "ss01" 1; }
        .num { font-variant-numeric: tabular-nums; letter-spacing: -0.02em; }
        .bg-grid { background-image: radial-gradient(rgba(255,255,255,.08) 1px, transparent 1px); background-size: 22px 22px; }
        @keyframes rise { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        .rise { animation: rise .5s ease both; }
        .rise-2 { animation: rise .5s .08s ease both; }
        .rise-3 { animation: rise .5s .16s ease both; }
    </style>
</head>
<body class="h-full bg-slate-50 font-sans text-slate-800 antialiased">
    @yield('body')
    @stack('scripts')
</body>
</html>
