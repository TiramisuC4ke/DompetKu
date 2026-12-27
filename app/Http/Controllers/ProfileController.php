<?php

namespace App\Http\Controllers;

use App\Services\FinanceSummary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ProfileController extends Controller
{
    public function edit(Request $request, FinanceSummary $summary): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'wallets' => $user->isAdmin() ? collect() : $summary->wallets($user),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'campus' => ['nullable', 'string', 'max:80'],
            'major' => ['nullable', 'string', 'max:80'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $old = $user->photo_path;
            $data['photo_path'] = $request->file('photo')->store('photos', 'local');

            if ($old) {
                Storage::disk('local')->delete($old);
            }
        }

        $user->update($data);

        return redirect()->route('profile')->with('status', 'Profil tersimpan.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $data['password']]);
        Auth::login($request->user());
        $request->session()->regenerate();

        return redirect()->route('profile')->with('status', 'Kata sandi diganti.');
    }

    /** Foto disimpan di disk privat dan hanya bisa dibuka pemiliknya. */
    public function photo(Request $request): Response
    {
        $path = $request->user()->photo_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
