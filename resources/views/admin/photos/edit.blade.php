@extends('layouts.app')

@section('title', 'Edit Foto')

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
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                    </svg>
                </span>
                <div>
                    <h1 class="text-base font-black tracking-tight text-slate-900">Edit Foto</h1>
                    <p class="mt-0.5 text-xs text-slate-500">Ubah judul, deskripsi, album, lokasi, atau ganti gambar.</p>
                </div>
            </div>

            <div class="mt-4 overflow-hidden rounded-2xl bg-slate-100">
                <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" class="aspect-[16/10] w-full object-cover">
            </div>

            <form method="POST" action="{{ route('admin.photos.update', $photo) }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="title" class="mb-1.5 block text-xs font-semibold text-slate-600">Judul foto</label>
                    <input id="title" name="title" type="text" required maxlength="120" value="{{ old('title', $photo->title) }}"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-xs font-semibold text-slate-600">
                        Deskripsi <span class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <textarea id="description" name="description" rows="3" maxlength="1000"
                              class="w-full resize-none rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">{{ old('description', $photo->description) }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="album_id" class="mb-1.5 block text-xs font-semibold text-slate-600">
                            Album <span class="font-normal text-slate-400">(opsional)</span>
                        </label>
                        <select id="album_id" name="album_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                            <option value="">Tanpa album</option>
                            @foreach ($albums as $album)
                                <option value="{{ $album->id }}" @selected(old('album_id', $photo->album_id) == $album->id)>{{ $album->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="location_id" class="mb-1.5 block text-xs font-semibold text-slate-600">Lokasi</label>
                        <select id="location_id" name="location_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none transition focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                            <option value="">Tanpa lokasi</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('location_id', $photo->location_id) == $location->id)>{{ $location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="image" class="mb-1.5 block text-xs font-semibold text-slate-600">
                        Ganti gambar <span class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                           class="block w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-700 file:mr-3 file:rounded-full file:border-0 file:bg-brand-600 file:px-3 file:py-1.5 file:text-[11px] file:font-bold file:text-white">
                    <p class="mt-1.5 text-[10px] text-slate-400">JPG, PNG, atau WEBP · maks 5 MB. Kosongkan untuk tetap pakai gambar sekarang.</p>
                </div>

                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl bg-brand-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-brand-600/20 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
@endsection
