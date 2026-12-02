<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Masuk ke galeri {{ $site['name'] }} sebagai member atau admin.">
    <title>@yield('title', 'Masuk') — {{ $site['name'] }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ $site['logo'] }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="toon min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="mx-auto grid min-h-screen max-w-[1400px] lg:grid-cols-[1.05fr_1fr]">
        <section class="relative hidden overflow-hidden bg-brand-900 p-10 text-white lg:flex lg:flex-col lg:justify-between xl:p-14">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-600/40 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-gold-500/20 blur-3xl"></div>
                <div class="absolute inset-0 opacity-[0.07]"
                     style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 44px 44px;"></div>
            </div>

            <div class="relative">
                <div class="flex items-center gap-4">
                    @include('partials.brand-logo', ['class' => 'h-16 w-16 p-1 shadow-xl'])
                    <div>
                        <p class="text-lg font-black tracking-tight">{{ $site['name'] }}</p>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-300">Galeri Sekolah</p>
                    </div>
                </div>

                <h1 class="mt-10 max-w-md text-4xl font-black leading-tight tracking-tight xl:text-5xl">
                    Setiap momen<br>
                    <span class="text-gold-300">layak dikenang.</span>
                </h1>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-300">
                    Jelajahi foto, fasilitas, dan prestasi {{ $site['name'] }}.
                    Beri suka, tinggalkan komentar, dan jadi bagian dari cerita sekolah.
                </p>

                <ul class="mt-8 space-y-3 text-sm text-slate-200">
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 text-gold-300">
                                <path d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z"/>
                            </svg>
                        </span>
                        Suka foto favoritmu
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 text-gold-300">
                                <path fill-rule="evenodd" d="M4.848 2.771A49.144 49.144 0 0 1 12 2.25c2.43 0 4.817.178 7.152.52 1.978.292 3.348 2.024 3.348 3.97v6.02c0 1.946-1.37 3.678-3.348 3.97a48.901 48.901 0 0 1-3.476.383.39.39 0 0 0-.297.17l-2.755 4.133a.75.75 0 0 1-1.248 0l-2.755-4.133a.39.39 0 0 0-.297-.17 48.9 48.9 0 0 1-3.476-.384c-1.978-.29-3.348-2.024-3.348-3.97V6.741c0-1.946 1.37-3.678 3.348-3.97Z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        Komentar dan diskusi
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 text-gold-300">
                                <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        Lokasi & peta sekolah
                    </li>
                </ul>
            </div>

            <div class="relative mt-10 overflow-hidden rounded-2xl border border-white/10 bg-white/5 shadow-2xl">
                <iframe src="{{ $site['maps_embed_url'] }}" title="Lokasi {{ $site['name'] }} di Google Maps"
                        class="h-44 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                <div class="flex items-center justify-between gap-3 px-4 py-3">
                    <p class="text-xs font-semibold text-slate-200">{{ $site['name'] }}</p>
                    <a href="{{ $site['maps_link'] }}" target="_blank" rel="noopener"
                       class="text-[11px] font-bold text-gold-300 transition hover:text-gold-200">Buka Google Maps ↗</a>
                </div>
            </div>
        </section>

        <section class="flex items-center justify-center px-4 py-10 sm:px-8 lg:py-14">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    @include('partials.brand-logo', ['class' => 'h-14 w-14 p-1 shadow-md ring-1 ring-slate-200'])
                    <div>
                        <p class="text-base font-black tracking-tight text-brand-900">{{ $site['name'] }}</p>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Galeri Sekolah</p>
                    </div>
                </div>

                @include('partials.flash')

                @yield('content')

                <p class="mt-8 text-center text-[11px] leading-relaxed text-slate-400">
                    Dengan masuk, kamu menyetujui untuk menjaga komentar tetap sopan dan ramah.
                </p>
                <p class="mt-2 text-center text-[11px] text-slate-400">Website created by Nathan</p>
            </div>
        </section>
    </div>
</body>
</html>
