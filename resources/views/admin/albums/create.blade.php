@extends('layouts.app')

@section('title', 'Tambah Album')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.index') }}"
           class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-[11px] font-bold text-brand-700 ring-1 ring-slate-200 transition hover:bg-slate-50">
            ← Kembali ke Admin
        </a>

        <div class="mt-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5V6a2.25 2.25 0 0 0-2.25-2.25h-4.5a2.25 2.25 0 0 0-1.8.9L10.5 7.5m9.75 0V18a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18V9.75A2.25 2.25 0 0 1 1.5 7.5h15Z"/>
                    </svg>
                </span>
                <div>
                    <h1 class="text-base font-black tracking-tight text-slate-900">Tambah Album</h1>
                    <p class="mt-0.5 text-xs text-slate-500">Buat album baru; bisa sekalian tambah 1-34 foto.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.albums.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="album-name" class="mb-1.5 block text-xs font-semibold text-slate-600">Nama album</label>
                    <input id="album-name" name="name" type="text" required maxlength="120" value="{{ old('name') }}"
                           placeholder="Contoh: Kegiatan Sekolah 2026"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="album-release-year" class="mb-1.5 block text-xs font-semibold text-slate-600">
                            Tahun rilis <span class="font-normal text-slate-400">(opsional)</span>
                        </label>
                        <input id="album-release-year" name="release_year" type="number" min="1900" max="{{ date('Y') + 1 }}"
                               value="{{ old('release_year') }}" placeholder="{{ date('Y') }}"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="album-location-id" class="mb-1.5 block text-xs font-semibold text-slate-600">
                            Lokasi foto <span class="font-normal text-slate-400">(opsional)</span>
                        </label>
                        <select id="album-location-id" name="location_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                            <option value="">Tanpa lokasi</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>{{ $location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="album-photos" class="mb-1.5 block text-xs font-semibold text-slate-600">
                        Tambah foto <span class="font-normal text-slate-400">(1-34 foto, opsional)</span>
                    </label>
                    <input id="album-photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple
                           class="block w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-700 file:mr-3 file:rounded-full file:border-0 file:bg-brand-600 file:px-3 file:py-1.5 file:text-[11px] file:font-bold file:text-white">
                    <p class="mt-1.5 text-[10px] text-slate-400">Pilih 1-34 gambar JPG/PNG/WEBP (maks 5 MB per foto). Judul diisi otomatis dari nama file.</p>
                </div>

                <div>
                    <label for="album-description" class="mb-1.5 block text-xs font-semibold text-slate-600">
                        Deskripsi <span class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <input id="album-description" name="description" type="text" maxlength="500" value="{{ old('description') }}"
                           placeholder="Singkat tentang isi album..."
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                </div>

                <div>
                    <input type="hidden" name="comments_enabled" value="0">
                    <label class="flex items-center gap-2.5 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-slate-600">
                        <input type="checkbox" name="comments_enabled" value="1" @checked(old('comments_enabled', '1')) class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-200">
                        Buka komentar untuk album ini
                    </label>
                </div>

                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl bg-brand-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-brand-600/20 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Buat Album
                </button>
            </form>
        </div>
    </div>
@endsection
