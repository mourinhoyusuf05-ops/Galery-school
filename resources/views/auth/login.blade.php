@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="mb-6">
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand-600">Selamat datang</p>
        <h2 class="mt-2 text-3xl font-black tracking-tight text-brand-950">Masuk ke Galeri</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Pilih peranmu. Member bisa langsung masuk sebagai guest, admin perlu memasukkan password sekolah.
        </p>
    </div>

    {{-- Member (upper button) --}}
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                </svg>
            </span>
            <div>
                <p class="text-base font-bold text-slate-900">Masuk sebagai Member</p>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                    Cukup klik tombol di bawah. Kamu langsung masuk sebagai guest dan bisa memberi suka serta komentar.
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('login.member') }}" class="mt-5 space-y-3">
            @csrf
            <div>
                <label for="member-name" class="mb-1.5 block text-xs font-semibold text-slate-600">
                    Nama panggilan <span class="font-normal text-slate-400">(opsional)</span>
                </label>
                <input id="member-name" name="name" type="text" maxlength="30" value="{{ old('name') }}"
                       placeholder="Contoh: Nathan"
                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-400 focus:bg-white focus:ring-4 focus:ring-brand-100">
                <p class="mt-1.5 text-[11px] text-slate-400">Kosongkan saja jika ingin nama tamu otomatis.</p>
            </div>

            <button type="submit"
                    class="group flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-700 via-brand-600 to-brand-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/25 transition hover:from-brand-800 hover:to-brand-600 focus:outline-none focus:ring-4 focus:ring-brand-200">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 transition group-hover:translate-x-0.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                </svg>
                Masuk sebagai Member (Guest)
            </button>
        </form>
    </div>

    <div class="my-5 flex items-center gap-3">
        <span class="h-px flex-1 bg-slate-200"></span>
        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">atau</span>
        <span class="h-px flex-1 bg-slate-200"></span>
    </div>

    {{-- Admin (lower button) --}}
    <div class="rounded-3xl border border-brand-900/20 bg-brand-900 p-5 text-white shadow-xl shadow-brand-900/20 sm:p-6">
        <div class="flex items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-gold-300 ring-1 ring-white/15">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                </svg>
            </span>
            <div>
                <p class="text-base font-bold">Masuk sebagai Admin</p>
                <p class="mt-1 text-xs leading-relaxed text-slate-300">
                    Kelola foto, album, logo, dan titik lokasi sekolah. Diperlukan password admin.
                </p>
            </div>
        </div>

        @if (session('login_failed') || $errors->has('password'))
            <div role="alert"
                 class="mt-4 rounded-2xl border border-rose-300/40 bg-rose-500/15 p-4 ring-1 ring-rose-300/20">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-rose-400/20 text-rose-200">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.008M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-black tracking-tight text-rose-100">Login fail</p>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-rose-200/90">
                            Password admin tidak sesuai. Periksa kembali lalu coba lagi.
                        </p>
                        <a href="{{ route('login') }}" id="try-again"
                           class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-[11px] font-bold text-brand-950 transition hover:bg-rose-50 focus:outline-none focus:ring-4 focus:ring-rose-200/40">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-4.992M2.985 19.644l4.571-4.57A7.5 7.5 0 1 1 19.5 12a7.5 7.5 0 0 1-2.928 5.928"/>
                            </svg>
                            Try again
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login.admin') }}" class="mt-5 space-y-3">
            @csrf
            <div>
                <label for="admin-password" class="mb-1.5 block text-xs font-semibold text-slate-300">Password admin</label>
                <input id="admin-password" name="password" type="password" required autocomplete="current-password"
                       placeholder="Masukkan password admin"
                       class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-400 focus:border-gold-300 focus:bg-white/15 focus:ring-4 focus:ring-gold-300/20">
                @error('password')
                    <p class="mt-1.5 text-[11px] font-semibold text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gold-400 px-5 py-3.5 text-sm font-bold text-brand-950 shadow-lg shadow-black/20 transition hover:bg-gold-300 focus:outline-none focus:ring-4 focus:ring-gold-300/30">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                </svg>
                Masuk sebagai Admin
            </button>
        </form>
    </div>
@endsection
