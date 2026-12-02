@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.index') }}"
           class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-[11px] font-bold text-brand-700 ring-1 ring-slate-200 transition hover:bg-slate-50">
            ← Kembali ke Admin
        </a>

        <div class="mt-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gold-300/30 text-brand-800 ring-1 ring-gold-300/50">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                        <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                    </svg>
                </span>
                <div>
                    <h1 class="text-base font-black tracking-tight text-slate-900">Tambah Lokasi</h1>
                    <p class="mt-0.5 text-xs text-slate-500">Buat titik lokasi untuk menandai foto. Cukup tempel link Google Maps.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.locations.store') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="location-name" class="mb-1.5 block text-xs font-semibold text-slate-600">Nama lokasi</label>
                    <input id="location-name" name="name" type="text" required maxlength="120" value="{{ old('name') }}"
                           placeholder="Contoh: Lab Komputer 1"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                </div>

                <div>
                    <label for="location-address" class="mb-1.5 block text-xs font-semibold text-slate-600">
                        Alamat <span class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <input id="location-address" name="address" type="text" maxlength="255" value="{{ old('address') }}"
                           placeholder="Contoh: Gedung B, lantai 2"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                </div>

                <div>
                    <label for="maps_embed_url" class="mb-1.5 block text-xs font-semibold text-slate-600">
                        Link Google Maps <span class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <textarea id="maps_embed_url" name="maps_embed_url" rows="2" maxlength="5000"
                              placeholder="Tempel link Google Maps di sini..."
                              class="w-full resize-none rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">{{ old('maps_embed_url') }}</textarea>
                    <p class="mt-1.5 text-[10px] leading-relaxed text-slate-400">
                        Cukup buka lokasi di Google Maps, salin link-nya (Bagikan → Salin link), lalu tempel di sini. Link biasa otomatis dibaca; kode &lt;iframe&gt; embed juga bisa ditempel.
                    </p>
                </div>

                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl bg-brand-900 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-brand-900/20 transition hover:bg-brand-800 focus:outline-none focus:ring-4 focus:ring-brand-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Simpan Lokasi
                </button>
            </form>
        </div>
    </div>
@endsection
