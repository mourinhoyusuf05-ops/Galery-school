<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Galeri resmi {{ $site['name'] }} — lihat foto kegiatan, fasilitas, dan momen terbaik sekolah.">
    <title>@yield('title', 'Galeri') — {{ $site['name'] }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ $site['logo'] }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="toon min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -left-24 -top-32 h-80 w-80 rounded-full bg-brand-200/40 blur-3xl"></div>
        <div class="absolute -right-24 top-40 h-96 w-96 rounded-full bg-gold-300/20 blur-3xl"></div>
    </div>

    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('gallery.index') }}" class="flex min-w-0 items-center gap-3">
                @include('partials.brand-logo', ['class' => 'h-11 w-11 shadow-sm ring-1 ring-slate-200'])
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold tracking-tight text-brand-900 sm:text-base">{{ $site['name'] }}</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Galeri Sekolah</span>
                </span>
            </a>

            <nav class="ml-auto flex items-center gap-1 sm:gap-1.5">
                <a href="{{ route('gallery.index') }}"
                   class="rounded-full px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-brand-900 sm:text-sm">
                    Galeri
                </a>
                @if (session('visitor.role') === 'admin')
                    <a href="{{ route('admin.index') }}"
                       class="rounded-full px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-50 sm:text-sm">
                        Admin
                    </a>
                @endif
            </nav>

            <div class="ml-1 flex items-center gap-2 border-l border-slate-200 pl-2 sm:ml-2 sm:pl-3">
                <span class="hidden text-right sm:block">
                    <span class="block max-w-[140px] truncate text-xs font-semibold text-slate-700">{{ session('visitor.name') }}</span>
                    <span class="block text-[10px] font-medium uppercase tracking-wider text-slate-400">
                        {{ session('visitor.role') === 'admin' ? 'Administrator' : 'Member / Guest' }}
                    </span>
                </span>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-900 text-xs font-bold text-gold-300 ring-2 ring-white shadow-sm">
                    {{ strtoupper(substr((string) session('visitor.name', 'G'), 0, 1)) }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar"
                            class="flex h-9 w-9 items-center justify-center rounded-full text-slate-400 transition hover:bg-rose-50 hover:text-rose-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="mt-6 border-t border-slate-200 bg-white/70">
        <div class="mx-auto max-w-7xl px-4 py-6 text-xs text-slate-500 sm:px-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <p>&copy; {{ date('Y') }} {{ $site['name'] }}. Galeri sekolah untuk seluruh komunitas.</p>

                <div class="flex flex-col gap-1.5">
                    <p class="font-bold text-slate-600">{{ $site['name'] }}</p>
                    @if (! empty($site['address']))
                        <p class="flex items-start gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-600">
                                <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ $site['address'] }}</span>
                        </p>
                    @endif
                    <a href="{{ $site['maps_link'] }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1 font-semibold text-brand-600 transition hover:text-brand-800">
                        Lihat lokasi di Google Maps
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                            <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h5a.75.75 0 0 1 0 1.5h-5Z" clip-rule="evenodd"/>
                            <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06.053L16.5 4.44v2.81a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.553l-9.056 8.194a.75.75 0 0 0-.053 1.06Z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>

                <p class="text-slate-400">Website created by Nathan</p>
            </div>
        </div>
    </footer>
</body>
</html>
