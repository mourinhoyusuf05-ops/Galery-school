@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="relative overflow-hidden rounded-3xl bg-brand-900 px-5 py-7 text-white shadow-xl shadow-brand-900/10 sm:px-8">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-brand-500/30 blur-3xl"></div>
            <div class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-gold-500/20 blur-3xl"></div>
        </div>

        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-gold-300/15 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-gold-300 ring-1 ring-gold-300/25">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-3.5 w-3.5">
                        <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z" clip-rule="evenodd"/>
                    </svg>
                    Panel Admin
                </span>
                <h1 class="mt-3 text-2xl font-black tracking-tight sm:text-3xl">Kelola Galeri Sekolah</h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-300">
                    Tambahkan foto dan album; atur logo serta titik lokasi; dan pantau interaksi member di {{ $site['name'] }}.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('gallery.index') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-white/20">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    </svg>
                    Lihat Galeri
                </a>
                <a href="{{ $site['maps_link'] }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-full bg-gold-400 px-4 py-2 text-xs font-bold text-brand-950 transition hover:bg-gold-300">
                    Google Maps ÃƒÂ¢Ã¢â‚¬Â Ã¢â‚¬â€
                </a>
            </div>
        </div>

        <div class="relative mt-6 grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ([
                ['label' => 'Total Foto', 'value' => $stats['photos']],
                ['label' => 'Album', 'value' => $stats['albums']],
                ['label' => 'Lokasi', 'value' => $stats['locations']],
                ['label' => 'Komentar', 'value' => $stats['comments']],
                ['label' => 'Suka', 'value' => $stats['likes']],
            ] as $stat)
                <div class="rounded-2xl bg-white/5 px-4 py-3 ring-1 ring-white/10">
                    <p class="text-xl font-black tracking-tight">{{ number_format($stat['value']) }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-black tracking-tight text-slate-900">Profil Website</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Ubah identitas sekolah yang tampil di seluruh halaman galeri.</p>
                </div>
            </div>
            <span class="self-start rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700 ring-1 ring-emerald-200">Tersimpan otomatis</span>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="mt-5">
            @csrf
            @method('PATCH')

            <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_240px]">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="school_name" class="mb-1.5 block text-xs font-semibold text-slate-600">Nama sekolah</label>
                        <input id="school_name" name="school_name" type="text" required maxlength="120"
                               value="{{ old('school_name', $site['name']) }}"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="address" class="mb-1.5 block text-xs font-semibold text-slate-600">Alamat singkat</label>
                        <input id="address" name="address" type="text" maxlength="255"
                               value="{{ old('address', $site['address']) }}"
                               placeholder="Contoh: Jl. Pendidikan No. 1"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="tagline" class="mb-1.5 block text-xs font-semibold text-slate-600">Tagline / deskripsi singkat</label>
                        <input id="tagline" name="tagline" type="text" maxlength="255"
                               value="{{ old('tagline', $site['tagline']) }}"
                               placeholder="Galeri kegiatan, fasilitas, dan momen terbaik sekolah."
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="maps_link" class="mb-1.5 block text-xs font-semibold text-slate-600">Link Google Maps</label>
                        <input id="maps_link" name="maps_link" type="text" maxlength="5000"
                               value="{{ old('maps_link', $site['maps_link']) }}"
                               placeholder="https://www.google.com/maps/..."
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="profile-maps-embed" class="mb-1.5 block text-xs font-semibold text-slate-600">URL embed peta</label>
                        <input id="profile-maps-embed" name="maps_embed_url" type="text" maxlength="5000"
                               value="{{ old('maps_embed_url', $site['maps_embed_url']) }}"
                               placeholder="Tempel link Google Maps atau URL embed peta..."
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                    </div>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-100">
                    <p class="text-xs font-semibold text-slate-600">Logo sekolah</p>
                    <div class="mt-3 flex items-center gap-3">
                        @include('partials.brand-logo', ['class' => 'h-16 w-16 p-1 shadow-sm ring-1 ring-slate-200'])
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-slate-700">Logo saat ini</p>
                            <p class="text-[10px] text-slate-400">PNG, JPG, atau WEBP Ãƒâ€šÃ‚Â· maks 2 MB</p>
                        </div>
                    </div>
                    <label for="logo" class="mt-3 flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-[11px] font-bold text-slate-600 transition hover:border-brand-300 hover:text-brand-700">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/>
                        </svg>
                        Ganti logo
                    </label>
                    <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                </div>
            </div>

            <div class="mt-5 flex flex-col-reverse items-stretch gap-2 sm:flex-row sm:items-center sm:justify-end">
                <p class="mr-auto hidden text-[11px] text-slate-400 sm:block">Perubahan langsung tampil di halaman login dan galeri.</p>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-brand-600 px-5 py-2.5 text-xs font-bold text-white shadow-lg shadow-brand-600/20 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                    </svg>
                    Simpan Profil Website
                </button>
            </div>
        </form>

        @if ($hasUploadedLogo)
            <form method="POST" action="{{ route('admin.profile.logo.destroy') }}" class="mt-3 flex justify-end"
                  onsubmit="return confirm('Hapus logo yang diunggah dan pakai logo bawaan sekolah?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-bold text-rose-600 ring-1 ring-rose-200 transition hover:bg-rose-50">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                    </svg>
                    Hapus Logo
                </button>
            </form>
        @endif
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-black tracking-tight text-slate-900">Tambah Foto Baru</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Unggah foto kegiatan atau fasilitas sekolah.</p>
                    </div>
                </div>

                <a href="{{ route('admin.albums.create') }}"
                   class="mt-3 inline-flex items-center gap-1 rounded-full bg-brand-600 px-3 py-1.5 text-[11px] font-bold text-white transition hover:bg-brand-700">
                    + Tambah Album
                </a>

                <form method="POST" action="{{ route('admin.photos.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="title" class="mb-1.5 block text-xs font-semibold text-slate-600">Judul foto</label>
                        <input id="title" name="title" type="text" required maxlength="120" value="{{ old('title') }}"
                               placeholder="Contoh: Praktik di Lab Komputer"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="description" class="mb-1.5 block text-xs font-semibold text-slate-600">
                            Deskripsi <span class="font-normal text-slate-400">(opsional)</span>
                        </label>
                        <textarea id="description" name="description" rows="3" maxlength="1000"
                                  placeholder="Ceritakan sedikit tentang momen ini..."
                                  class="w-full resize-none rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="photo-album-id" class="mb-1.5 block text-xs font-semibold text-slate-600">
                            Album <span class="font-normal text-slate-400">(opsional)</span>
                        </label>
                        <select id="photo-album-id" name="album_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                            <option value="">Tanpa album</option>
                            @foreach ($albums as $album)
                                <option value="{{ $album->id }}" @selected(old('album_id') == $album->id)>{{ $album->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="location_id" class="mb-1.5 block text-xs font-semibold text-slate-600">Lokasi</label>
                        <select id="location_id" name="location_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                            <option value="">Tanpa lokasi</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>{{ $location->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-600">File foto</label>
                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required
                               class="sr-only" data-image-input>
                        <label for="image"
                               class="group flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-center transition hover:border-brand-300 hover:bg-brand-50/50">
                            <img data-image-preview alt="Pratinjau foto" class="hidden h-40 w-full rounded-xl object-cover">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm ring-1 ring-slate-200 transition group-hover:text-brand-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/>
                                </svg>
                            </span>
                            <span class="text-xs font-bold text-slate-700">Klik untuk pilih foto</span>
                            <span class="text-[10px] text-slate-400">JPG, PNG, atau WEBP Ãƒâ€šÃ‚Â· maksimal 5 MB</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-2xl bg-brand-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-brand-600/20 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-200">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Tambahkan ke Galeri
                    </button>
                </form>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-black tracking-tight text-slate-900">Kelola Foto</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Hapus foto yang tidak lagi ditampilkan.</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500">{{ $photos->count() }} foto</span>
                </div>

                @if ($photos->isEmpty())
                    <p class="mt-4 rounded-2xl bg-slate-50 px-4 py-8 text-center text-xs text-slate-500">
                        Belum ada foto. Tambahkan foto pertama melalui formulir di atas.
                    </p>
                @else
                    <ul class="mt-4 divide-y divide-slate-100">
                        @foreach ($photos as $photo)
                            <li class="flex items-center gap-3 py-3">
                                <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" loading="lazy"
                                     class="h-14 w-16 shrink-0 rounded-xl object-cover ring-1 ring-slate-200">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-bold text-slate-800">{{ $photo->title }}</p>
                                    <p class="mt-0.5 truncate text-[10px] text-slate-400">
                                        {{ $photo->location?->name ?? 'Tanpa lokasi' }} Ãƒâ€šÃ‚Â·
                                        {{ $photo->likes_count }} suka Ãƒâ€šÃ‚Â·
                                        {{ $photo->comments_count }} komentar
                                    </p>
                                </div>
                                <a href="{{ route('admin.photos.edit', $photo) }}" title="Edit foto" aria-label="Edit foto"
                                   class="flex h-8 w-8 items-center justify-center rounded-full text-slate-300 transition hover:bg-brand-50 hover:text-brand-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 1.5 6H10"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}"
                                      onsubmit="return confirm('Hapus foto ini beserta suka dan komentarnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus foto" aria-label="Hapus foto"
                                            class="flex h-8 w-8 items-center justify-center rounded-full text-slate-300 transition hover:bg-rose-50 hover:text-rose-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gold-300/30 text-brand-800 ring-1 ring-gold-300/50">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                            <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-black tracking-tight text-slate-900">Tambah Lokasi</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Buat titik lokasi untuk menandai foto.</p>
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
                            Cukup buka lokasi di Google Maps, salin link-nya (Bagikan ÃƒÂ¢Ã¢â‚¬Â Ã¢â‚¬â„¢ Salin link), lalu tempel di sini. Link biasa otomatis dibaca; kode &lt;iframe&gt; embed juga bisa ditempel.
                        </p>

                        <button type="submit"
                                class="mt-3 flex w-full items-center justify-center gap-2 rounded-2xl bg-brand-900 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-brand-900/20 transition hover:bg-brand-800 focus:outline-none focus:ring-4 focus:ring-brand-200">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            ADD LOCATION
                        </button>
                    </div>
                </form>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-black tracking-tight text-slate-900">Daftar Lokasi</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Lokasi yang tampil di sidebar galeri.</p>
                    </div>
                </div>

                @if ($locations->isEmpty())
                    <p class="mt-4 rounded-2xl bg-slate-50 px-4 py-8 text-center text-xs text-slate-500">
                        Belum ada lokasi. Tambahkan lokasi pertama melalui formulir di atas.
                    </p>
                @else
                    <ul class="mt-4 space-y-2">
                        @foreach ($locations as $location)
                            <li class="flex items-center gap-3 rounded-2xl bg-slate-50 px-3 py-2.5 ring-1 ring-slate-100">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-brand-600 ring-1 ring-slate-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                                        <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-bold text-slate-800">{{ $location->name }}</p>
                                    <p class="truncate text-[10px] text-slate-400">
                                        {{ $location->address ?: 'Tanpa alamat' }} Ãƒâ€šÃ‚Â· {{ $location->photos_count }} foto
                                    </p>
                                </div>
                                <form method="POST" action="{{ route('admin.locations.destroy', $location) }}"
                                      onsubmit="return confirm('Hapus lokasi ini? Foto tetap ada tanpa lokasi.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus lokasi" aria-label="Hapus lokasi"
                                            class="flex h-8 w-8 items-center justify-center rounded-full text-slate-300 transition hover:bg-rose-50 hover:text-rose-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif

            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5V6a2.25 2.25 0 0 0-2.25-2.25h-4.5a2.25 2.25 0 0 0-1.8.9L10.5 7.5m9.75 0V18a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18V9.75A2.25 2.25 0 0 1 5.25 7.5h15Z"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-black tracking-tight text-slate-900">Tambah Album</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Kelompokkan foto berdasarkan tema kegiatan.</p>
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
                            Tambah foto <span class="font-normal text-slate-400">(1-34 foto)</span>
                        </label>
                        <input id="album-photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple
                               class="block w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-700 file:mr-3 file:rounded-full file:border-0 file:bg-brand-600 file:px-3 file:py-1.5 file:text-[11px] file:font-bold file:text-white">
                        <p class="mt-1.5 text-[10px] text-slate-400">Pilih 1-34 gambar JPG/PNG/WEBP (maks 5 MB per foto). Judul diisi otomatis dari nama file. Bisa kosong untuk album tanpa foto.</p>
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

                <div class="mt-5 border-t border-slate-100 pt-4">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs font-bold text-slate-700">Daftar Album</p>
                        <a href="{{ route('admin.albums.create') }}"
                           class="inline-flex items-center gap-1 rounded-full bg-brand-600 px-2.5 py-1 text-[10px] font-bold text-white transition hover:bg-brand-700">
                            + Tambah Album
                        </a>
                    </div>

                    @if ($albums->isEmpty())
                        <p class="mt-3 rounded-2xl bg-slate-50 px-4 py-6 text-center text-xs text-slate-500">
                            Belum ada album. Buat album pertama di atas.
                        </p>
                    @else
                        <ul class="mt-3 space-y-2">
                            @foreach ($albums as $album)
                                <li class="flex items-center gap-3 rounded-2xl bg-slate-50 px-3 py-2.5 ring-1 ring-slate-100">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-xs font-bold text-slate-800">
                                            {{ $album->name }}
                                            @if ($album->release_year)
                                                <span class="text-slate-400">Ãƒâ€šÃ‚Â· {{ $album->release_year }}</span>
                                            @endif
                                        </p>
                                        <p class="truncate text-[10px] text-slate-400">
                                            {{ $album->photos_count }} foto
                                        </p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.albums.comments.toggle', $album) }}"
                                          title="{{ $album->comments_enabled ? 'Tutup komentar' : 'Buka komentar' }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" title="{{ $album->comments_enabled ? 'Tutup komentar' : 'Buka komentar' }}"
                                                class="rounded-full px-2.5 py-1 text-[10px] font-bold ring-1 transition {{ $album->comments_enabled ? 'bg-emerald-50 text-emerald-700 ring-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 ring-slate-200 hover:bg-slate-200' }}">
                                            {{ $album->comments_enabled ? 'Komentar: buka' : 'Komentar: tutup' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.albums.destroy', $album) }}"
                                          onsubmit="return confirm('Hapus album ini? Foto tetap tersimpan tanpa album.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus album" aria-label="Hapus album"
                                                class="flex h-8 w-8 items-center justify-center rounded-full text-slate-300 transition hover:bg-rose-50 hover:text-rose-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                            </svg>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="rounded-3xl border border-brand-100 bg-gradient-to-br from-brand-50 to-white p-5 shadow-sm">
                <p class="text-sm font-bold text-brand-900">Tips mengelola galeri</p>
                <ul class="mt-3 space-y-2 text-xs leading-relaxed text-slate-600">
                    <li class="flex gap-2">
                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-400"></span>
                        Gunakan foto lanskap (16:10) agar tampilan feed tetap rapi.
                    </li>
                    <li class="flex gap-2">
                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-400"></span>
                        Tambahkan lokasi terlebih dahulu, lalu pilih saat mengunggah foto.
                    </li>
                    <li class="flex gap-2">
                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-400"></span>
                        Admin dapat menghapus komentar member langsung dari halaman galeri.
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
