<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Chie · SENA')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-900 min-h-screen antialiased">
    <header class="sticky top-0 z-30 bg-white/85 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#00324D] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                    <span class="text-[#39A900]">C</span>
                </div>
                <div class="leading-tight">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Chie · SENA</span>
                    <h1 class="text-sm sm:text-base font-bold text-slate-900">@yield('header_title', 'Panel')</h1>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @yield('header_action')
                @auth
                    <button type="button"
                            id="mobile-menu-toggle"
                            onclick="toggleMobileMenu()"
                            aria-label="Abrir menú"
                            aria-expanded="false"
                            aria-controls="main-nav"
                            class="sm:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition">
                        <svg id="mobile-menu-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="mobile-menu-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endauth
            </div>
        </div>

        @auth
            @php($role = auth()->user()->role)
            <nav id="main-nav" aria-label="Menú principal" class="hidden sm:flex max-w-4xl mx-auto px-4 sm:px-6 pb-3 flex-col sm:flex-row sm:items-center gap-1.5 sm:overflow-x-auto text-xs">
                @if ($role === 'Aprendiz')
                    <a href="{{ route('aprendices.mi-qr') }}"
                       class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('aprendices.mi-qr') ? 'bg-[#00324D] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Mi QR
                    </a>
                    <a href="{{ route('justificaciones.index') }}"
                       class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('justificaciones.index') ? 'bg-[#00324D] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Justificaciones
                    </a>
                @endif
                @if (in_array($role, ['Coordinador', 'Instructor'], true))
                    <a href="{{ route('reportes.index') }}"
                       class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('reportes.index') ? 'bg-[#00324D] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Reportes
                    </a>
                @endif
                @if (in_array($role, ['Admin', 'Instructor'], true))
                    <a href="{{ route('fichas.index') }}"
                       class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('fichas.index') ? 'bg-[#00324D] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Fichas
                    </a>
                @endif
                @if ($role === 'Admin')
                    <a href="{{ route('fichas.create') }}"
                       class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('fichas.create') ? 'bg-[#00324D] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Nueva Ficha
                    </a>
                    <a href="{{ route('aprendices.import') }}"
                       class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('aprendices.import') ? 'bg-[#00324D] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Importar Aprendices
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('admin.users.index') ? 'bg-[#00324D] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Usuarios y Roles
                    </a>
                    <a href="{{ route('admin.trimestres.index') }}"
                       class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('admin.trimestres.index') ? 'bg-[#00324D] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        Trimestres
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="sm:ml-auto">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto text-left px-3.5 py-1.5 rounded-full text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                        Salir
                    </button>
                </form>
            </nav>
        @endauth
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-6 flex flex-col gap-5">
        @yield('content')
    </main>

    @if (session('status'))
        <div role="status" data-auto-dismiss="5000"
             class="fixed bottom-4 right-4 z-50 max-w-sm w-[calc(100%-2rem)] rounded-2xl bg-[#00324D] text-white px-4 py-3 text-sm font-medium shadow-xl ring-1 ring-white/10 flex items-center justify-between gap-3 transition-all duration-300 ease-out translate-y-4 opacity-0">
            <span class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#39A900] shrink-0"></span>
                <span>{{ session('status') }}</span>
            </span>
            <button type="button" onclick="dismissAlert(this.parentElement)" aria-label="Cerrar mensaje"
                    class="text-slate-300 hover:text-white font-bold text-xs px-1.5 py-0.5 rounded-lg hover:bg-white/10">
                ✕
            </button>
        </div>
    @endif

    <script>
        function toggleMobileMenu() {
            const nav = document.getElementById('main-nav');
            const btn = document.getElementById('mobile-menu-toggle');
            const openIcon = document.getElementById('mobile-menu-icon-open');
            const closeIcon = document.getElementById('mobile-menu-icon-close');
            if (!nav || !btn) return;

            const isHidden = nav.classList.toggle('hidden');
            nav.classList.toggle('flex', !isHidden);
            btn.setAttribute('aria-expanded', String(!isHidden));
            btn.setAttribute('aria-label', isHidden ? 'Abrir menú' : 'Cerrar menú');
            openIcon?.classList.toggle('hidden', !isHidden);
            closeIcon?.classList.toggle('hidden', isHidden);
        }

        function dismissAlert(el) {
            if (!el || el.dataset.dismissing) return;
            el.dataset.dismissing = 'true';
            el.classList.add('opacity-0', 'translate-y-4');
            setTimeout(() => el.remove(), 300);
        }

        document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
            requestAnimationFrame(() => {
                el.classList.remove('translate-y-4', 'opacity-0');
            });
            const delay = parseInt(el.dataset.autoDismiss, 10) || 5000;
            setTimeout(() => dismissAlert(el), delay);
        });

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        }
    </script>
</body>
</html>
