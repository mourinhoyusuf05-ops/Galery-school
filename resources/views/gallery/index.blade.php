@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    <section class="relative overflow-hidden rounded-3xl bg-brand-900 px-5 py-8 text-white shadow-xl shadow-brand-900/10 sm:px-8 sm:py-10">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-brand-500/30 blur-3xl"></div>
            <div class="absolute -bottom-28 left-10 h-72 w-72 rounded-full bg-gold-500/20 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.06]"
                 style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 42px 42px;"></div>
        </div>

        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-gold-300 ring-1 ring-white/15">
                    <span class="h-1.5 w-1.5 rounded-full bg-gold-300"></span>
                    Galeri Resmi Sekolah
                </span>
                <h1 class="mt-4 text-3xl font-black leading-tight tracking-tight sm:text-4xl">
                    Momen & fasilitas<br>
                    <span class="text-gold-300">{{ $site['name'] }}</span>
                </h1>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-300">
                    {{ $site['tagline'] }} Beri suka pada foto favoritmu, lalu tinggalkan komentar untuk ikut meramaikan.
                </p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ $site['maps_link'] }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-full bg-gold-400 px-4 py-2 text-xs font-bold text-brand-950 shadow-lg transition hover:bg-gold-300">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                            <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                        </svg>
                        Lihat Lokasi Sekolah
                    </a>
                    @if (session('visitor.role') === 'admin')
                        <a href="{{ route('admin.index') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-white/20">
                            Kelola Galeri
                        </a>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl bg-white/5 p-4 ring-1 ring-white/10 backdrop-blur">
                @include('partials.brand-logo', ['class' => 'h-16 w-16 p-1 shadow-lg'])
                <div>
                    <p class="text-sm font-bold">{{ $site['name'] }}</p>
                    <p class="text-xs text-slate-300">Sekolah Menengah Kejuruan</p>
                    <p class="mt-1 inline-flex items-center gap-1 rounded-full bg-gold-300/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-gold-300">
                        Teknologi Informasi
                    </p>
                </div>
            </div>
        </div>

        <div class="relative mt-7 grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ([
                ['label' => 'Foto', 'value' => $stats['photos']],
                ['label' => 'Album', 'value' => $stats['albums']],
                ['label' => 'Lokasi', 'value' => $stats['locations']],
                ['label' => 'Suka', 'value' => $stats['likes']],
                ['label' => 'Komentar', 'value' => $stats['comments']],
            ] as $stat)
                <div class="rounded-2xl bg-white/5 px-4 py-3 ring-1 ring-white/10">
                    <p class="text-xl font-black tracking-tight text-white">{{ number_format($stat['value']) }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    @if ($selectedAlbum)
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-brand-200 bg-brand-50 px-4 py-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-600">Album Dipilih</p>
                <p class="mt-0.5 text-sm font-black text-brand-950">
                    {{ $selectedAlbum->name }}
                    @if ($selectedAlbum->release_year)
                        <span class="text-brand-500">· {{ $selectedAlbum->release_year }}</span>
                    @endif
                </p>
                @if ($selectedAlbum->description)
                    <p class="mt-0.5 text-xs text-brand-800/70">{{ $selectedAlbum->description }}</p>
                @endif
            </div>
            <a href="{{ route('gallery.index') }}"
               class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-[11px] font-bold text-brand-700 ring-1 ring-brand-200 transition hover:bg-brand-100">
                Lihat semua album
            </a>
        </div>
    @endif

    <div class="mt-7 grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
        <section class="min-w-0 space-y-5">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <h2 class="text-lg font-black tracking-tight text-slate-900">Feed Galeri</h2>
                    <p class="text-xs text-slate-500">Foto terbaru dari {{ $site['name'] }}</p>
                </div>
                <span class="shrink-0 rounded-full bg-white px-3 py-1 text-[11px] font-bold text-slate-500 ring-1 ring-slate-200">
                    {{ $photos->total() }} foto
                </span>
            </div>

            @forelse ($photos as $photo)
                @php($isLiked = $photo->isLikedBy($visitorToken))

                <article id="photo-{{ $photo->id }}"
                         class="animate-fade-up overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
                    <div class="flex items-center gap-3 px-4 py-4 sm:px-5">
                        @include('partials.brand-logo', ['class' => 'h-10 w-10 p-0.5 ring-1 ring-slate-200'])
                        <div class="min-w-0 flex-1">
                            <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm font-bold text-slate-900">
                                {{ $site['name'] }}
                                <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-brand-700 ring-1 ring-brand-100">Official</span>
                            </p>
                            <p class="mt-0.5 flex flex-wrap items-center gap-x-1.5 text-[11px] text-slate-500">
                                <span>{{ $photo->location?->name ?? 'Galeri Sekolah' }}</span>
                                @if ($photo->album)
                                    <span class="text-slate-300">•</span>
                                    <span>{{ $photo->album->name }}</span>
                                @endif
                                <span class="text-slate-300">•</span>
                                <time datetime="{{ $photo->created_at->toIso8601String() }}">{{ $photo->created_at->diffForHumans() }}</time>
                            </p>
                        </div>

                        @if (session('visitor.role') === 'admin')
                            <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}"
                                  onsubmit="return confirm('Hapus foto ini beserta suka dan komentarnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus foto" aria-label="Hapus foto"
                                        class="flex h-8 w-8 items-center justify-center rounded-full text-slate-300 transition hover:bg-rose-50 hover:text-rose-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4.5 w-4.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="relative bg-slate-100">
                        <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" loading="lazy"
                             class="aspect-[16/10] w-full object-cover">
                        @if ($photo->location)
                            <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-black/55 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-3 w-3 text-gold-300">
                                    <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                                </svg>
                                {{ $photo->location->name }}
                            </span>
                        @endif
                    </div>

                    <div class="px-4 pb-5 pt-4 sm:px-5">
                        <h3 class="text-base font-black tracking-tight text-slate-900 sm:text-lg">{{ $photo->title }}</h3>
                        @if ($photo->description)
                            <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $photo->description }}</p>
                        @endif

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('likes.toggle', $photo) }}">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ $isLiked ? 'bg-rose-50 text-rose-600 ring-1 ring-rose-200' : 'text-slate-500 hover:bg-rose-50 hover:text-rose-600' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                         fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8"
                                         class="h-4.5 w-4.5 transition {{ $isLiked ? 'scale-110' : '' }}">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                                    </svg>
                                    <span>{{ number_format($photo->likes_count) }}</span>
                                    <span class="hidden sm:inline">{{ $isLiked ? 'Disukai' : 'Suka' }}</span>
                                </button>
                            </form>

                            <a href="#comments-{{ $photo->id }}" data-comment-toggle="{{ $photo->id }}" aria-expanded="false"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold text-slate-500 transition hover:bg-brand-50 hover:text-brand-700">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4.5 w-4.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785A5.969 5.969 0 0 0 6 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337Z"/>
                                </svg>
                                <span>{{ number_format($photo->comments_count) }}</span>
                                <span class="hidden sm:inline">Komentar</span>
                            </a>

                            @if ($photo->location)
                                <span class="ml-auto inline-flex items-center gap-1 rounded-full bg-slate-50 px-2.5 py-1 text-[10px] font-semibold text-slate-500 ring-1 ring-slate-200">
                                    {{ $photo->location->name }}
                                </span>
                            @endif
                        </div>

                        <div id="comments-{{ $photo->id }}" class="mt-4 border-t border-slate-100 pt-4 hidden">
                            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
                                </svg>
                                Komentar ({{ $photo->comments_count }})
                            </div>

                            @if ($photo->comments->isNotEmpty())
                                <div class="mt-3 space-y-2.5">
                                    @foreach ($photo->comments as $comment)
                                        @php($isOwnComment = $comment->isOwnedBy($visitorToken))
                                        <div class="rounded-2xl bg-slate-50 p-3 ring-1 ring-slate-100">
                                            <div class="flex items-start gap-2.5">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-900 text-[11px] font-bold text-gold-300">
                                                    {{ strtoupper(substr($comment->author_name, 0, 1)) }}
                                                </span>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                                        <p class="text-xs font-bold text-slate-800">{{ $comment->author_name }}</p>
                                                        @if ($isOwnComment)
                                                            <span class="rounded-full bg-brand-100 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-brand-700">Anda</span>
                                                        @endif
                                                        <span class="text-[10px] text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                                                    </div>

                                                    <div id="comment-view-{{ $comment->id }}">
                                                        <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $comment->body }}</p>
                                                    </div>

                                                    <form id="comment-edit-{{ $comment->id }}" method="POST"
                                                          action="{{ route('comments.update', $comment) }}" class="mt-2 hidden">
                                                        @csrf
                                                        @method('PATCH')
                                                        <textarea name="body" rows="2" maxlength="500" required
                                                                  class="w-full resize-none rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-brand-400 focus:ring-4 focus:ring-brand-100">{{ $comment->body }}</textarea>
                                                        <div class="mt-1.5 flex gap-1.5">
                                                            <button type="submit"
                                                                    class="rounded-full bg-brand-600 px-3 py-1 text-[11px] font-bold text-white transition hover:bg-brand-700">
                                                                Simpan
                                                            </button>
                                                            <button type="button" data-comment-edit-cancel="{{ $comment->id }}"
                                                                    class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-slate-500 ring-1 ring-slate-200 transition hover:bg-slate-100">
                                                                Batal
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>

                                                @if ($isOwnComment || session('visitor.role') === 'admin')
                                                    <div class="flex shrink-0 items-center gap-0.5">
                                                        @if ($isOwnComment)
                                                            <button type="button" data-comment-edit-toggle="{{ $comment->id }}"
                                                                    title="Edit komentar" aria-label="Edit komentar"
                                                                    class="flex h-7 w-7 items-center justify-center rounded-full text-slate-400 transition hover:bg-brand-50 hover:text-brand-600">
                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/>
                                                                </svg>
                                                            </button>
                                                        @endif
                                                        <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                                                              onsubmit="return confirm('Hapus komentar ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Hapus komentar" aria-label="Hapus komentar"
                                                                    class="flex h-7 w-7 items-center justify-center rounded-full text-slate-400 transition hover:bg-rose-50 hover:text-rose-600">
                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if ($photo->commentsEnabled())
                                <form method="POST" action="{{ route('comments.store', $photo) }}" class="mt-3 flex items-start gap-2.5">
                                    @csrf
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-[11px] font-bold text-brand-700">
                                        {{ strtoupper(substr((string) session('visitor.name', 'G'), 0, 1)) }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <textarea name="body" rows="1" maxlength="500" required
                                                  placeholder="Tulis komentar sebagai {{ session('visitor.name') }}..."
                                                  class="w-full resize-none rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100"></textarea>
                                        <div class="mt-1.5 flex items-center justify-between gap-2">
                                            <p class="text-[10px] text-slate-400">Maks. 500 karakter</p>
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 rounded-full bg-brand-600 px-3.5 py-1.5 text-[11px] font-bold text-white transition hover:bg-brand-700">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-3.5 w-3.5">
                                                    <path d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z"/>
                                                </svg>
                                                Kirim
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @else
                                <p class="mt-3 rounded-2xl bg-slate-50 px-4 py-3 text-xs font-semibold text-slate-400 ring-1 ring-slate-100">
                                    Komentar untuk album ini ditutup.
                                </p>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-7 w-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                        </svg>
                    </div>
                    <p class="mt-4 text-sm font-bold text-slate-700">Belum ada foto di galeri</p>
                    <p class="mt-1 text-xs text-slate-500">Admin dapat menambahkan foto pertama melalui halaman admin.</p>
                    @if (session('visitor.role') === 'admin')
                        <a href="{{ route('admin.index') }}"
                           class="mt-4 inline-flex items-center gap-2 rounded-full bg-brand-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-700">
                            Tambah Foto Sekarang
                        </a>
                    @endif
                </div>
            @endforelse

            @if ($photos->hasPages())
                <div class="rounded-3xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                    {{ $photos->links() }}
                </div>
            @endif

        </section>

        <aside class="space-y-5 lg:sticky lg:top-24 lg:self-start">
            <div class="rounded-3xl border border-brand-100 bg-gradient-to-br from-brand-50 to-white p-4 shadow-sm">
                <p class="text-sm font-bold text-brand-900">Cara berinteraksi</p>
                <ul class="mt-3 space-y-2.5 text-xs leading-relaxed text-slate-600">
                    <li class="flex gap-2">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-3 w-3">
                                <path d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z"/>
                            </svg>
                        </span>
                        Klik <span class="font-semibold text-slate-800">Suka</span> untuk menyimpan foto favoritmu.
                    </li>
                    <li class="flex gap-2">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-3 w-3">
                                <path fill-rule="evenodd" d="M4.848 2.771A49.144 49.144 0 0 1 12 2.25c2.43 0 4.817.178 7.152.52 1.978.292 3.348 2.024 3.348 3.97v6.02c0 1.946-1.37 3.678-3.348 3.97a48.901 48.901 0 0 1-3.476.383.39.39 0 0 0-.297.17l-2.755 4.133a.75.75 0 0 1-1.248 0l-2.755-4.133a.39.39 0 0 0-.297-.17 48.9 48.9 0 0 1-3.476-.384c-1.978-.29-3.348-2.024-3.348-3.97V6.741c0-1.946 1.37-3.678 3.348-3.97Z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        Tulis komentar, lalu <span class="font-semibold text-slate-800">edit</span> atau hapus komentarmu sendiri.
                    </li>
                    <li class="flex gap-2">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-gold-300/40 text-brand-900">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-3 w-3">
                                <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        Admin dapat menambah atau menghapus foto, album, lokasi, logo, dan komentar.
                    </li>
                </ul>
            </div>
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-3 px-4 py-3">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900">Lokasi Sekolah</p>
                        <p class="truncate text-[11px] text-slate-500">{{ $site['name'] }}</p>
                    </div>
                    <a href="{{ $site['maps_link'] }}" target="_blank" rel="noopener"
                       class="shrink-0 text-[11px] font-bold text-brand-600 transition hover:text-brand-800">Buka Maps ↗</a>
                </div>
                <iframe src="{{ $site['maps_embed_url'] }}" title="Peta lokasi {{ $site['name'] }}"
                        class="h-56 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold text-slate-900">Titik Lokasi</p>
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500">{{ $locations->count() }}</span>
                </div>

                @if ($locations->isEmpty())
                    <p class="mt-3 rounded-2xl bg-slate-50 px-3 py-4 text-center text-xs text-slate-500">
                        Belum ada lokasi. Admin dapat menambahkannya.
                    </p>
                @else
                    <ul class="mt-3 space-y-2">
                        @foreach ($locations as $location)
                            <li class="flex items-center justify-between gap-2 rounded-2xl bg-slate-50 px-3 py-2 ring-1 ring-slate-100">
                                <span class="flex min-w-0 items-center gap-2">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-3.5 w-3.5">
                                            <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                                        </svg>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-xs font-bold text-slate-700">{{ $location->name }}</span>
                                        @if ($location->address)
                                            <span class="block truncate text-[10px] text-slate-400">{{ $location->address }}</span>
                                        @endif
                                    </span>
                                </span>
                                <span class="shrink-0 rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-slate-500 ring-1 ring-slate-200">
                                    {{ $location->photos_count }} foto
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-bold text-slate-900">Album Galeri</p>
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500">{{ $albums->count() }}</span>
                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('gallery.index') }}"
                       class="rounded-full px-2.5 py-1 text-[10px] font-bold ring-1 transition {{ $selectedAlbum ? 'bg-white text-slate-500 ring-slate-200 hover:bg-slate-50' : 'bg-brand-600 text-white ring-brand-600' }}">
                        Semua
                    </a>
                    @forelse ($albums as $album)
                        <a href="{{ route('gallery.index', ['album' => $album->id]) }}"
                           class="rounded-full px-2.5 py-1 text-[10px] font-bold ring-1 transition {{ $selectedAlbum?->id === $album->id ? 'bg-brand-600 text-white ring-brand-600' : 'bg-white text-slate-600 ring-slate-200 hover:bg-brand-50 hover:text-brand-700' }}">
                            {{ $album->name }}
                            @if ($album->release_year)
                                <span class="opacity-60">· {{ $album->release_year }}</span>
                            @endif
                            <span class="ml-1 opacity-70">{{ $album->photos_count }}</span>
                        </a>
                    @empty
                        <p class="text-[11px] text-slate-400">Belum ada album.</p>
                    @endforelse
                </div>
            </div>

        </aside>
    </div>
@endsection
