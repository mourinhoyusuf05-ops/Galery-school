<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the entry screen with the member and admin options.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('visitor.token')) {
            return redirect()->route('gallery.index');
        }

        return view('auth.login');
    }

    /**
     * Enter the gallery as a guest member.
     */
    public function loginAsMember(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['nullable', 'string', 'max:30'],
        ]);

        $validated = $validator->validate();
        $name = filled($validated['name'] ?? null)
            ? trim($validated['name'])
            : 'Tamu '.random_int(100, 999);

        $request->session()->regenerate();
        $request->session()->put('visitor', [
            'role' => 'member',
            'name' => $name,
            'token' => (string) Str::uuid(),
        ]);

        return redirect()
            ->route('gallery.index')
            ->with('status', "Selamat datang, {$name}! Anda masuk sebagai member (guest).");
    }

    /**
     * Enter the admin area using the shared admin password.
     */
    public function loginAsAdmin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $adminPassword = (string) config('gallery.admin_password');

        if (! hash_equals($adminPassword, $validated['password'])) {
            $request->session()->flash('login_failed', true);

            throw ValidationException::withMessages([
                'password' => 'Login fail. Password admin tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('visitor', [
            'role' => 'admin',
            'name' => 'Admin Sekolah',
            'token' => (string) Str::uuid(),
        ]);

        return redirect()
            ->route('admin.index')
            ->with('status', 'Berhasil masuk sebagai admin sekolah.');
    }

    /**
     * Leave the current session.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda telah keluar dari galeri.');
    }
}
