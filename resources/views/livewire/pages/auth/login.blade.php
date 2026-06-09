<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        if (auth()->user()?->is_admin) {
            $this->redirect(url('/admin'), navigate: true);
            return;
        }

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-6">
    <div class="text-center">
        <a href="/" wire:navigate class="inline-flex items-center justify-center gap-2 text-2xl font-extrabold text-indigo-900">
            <span>Portable Camp</span>
        </a>
        <p class="mt-3 text-sm text-gray-500">Masuk untuk melihat pesanan Anda, unduh invoice, dan mengelola checkout container.</p>
    </div>

    <div class="rounded-3xl bg-slate-50 p-8 shadow-lg ring-1 ring-black/5">
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login" class="space-y-5">
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                <x-text-input wire:model="form.email" id="email" class="mt-2 block w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-600 focus:ring-indigo-600" type="email" name="email" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2 text-sm text-red-600" />
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                <x-text-input wire:model="form.password" id="password" class="mt-2 block w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-600 focus:ring-indigo-600" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('form.password')" class="mt-2 text-sm text-red-600" />
            </div>

            <div class="flex items-center justify-between gap-4">
                <label for="remember" class="inline-flex items-center gap-2 text-sm text-gray-600">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" name="remember">
                    Ingat saya
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('password.request') }}" wire:navigate>
                        Lupa password?
                    </a>
                @endif
            </div>

            <button type="submit" class="flex w-full items-center justify-center rounded-full bg-indigo-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-800">
                Masuk
            </button>
        </form>
    </div>

    <p class="text-center text-sm text-gray-500">
        Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-indigo-700 hover:text-indigo-900" wire:navigate>Daftar sekarang</a>
    </p>
</div>
