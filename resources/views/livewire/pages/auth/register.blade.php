<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-6">
    <div class="text-center">
        <a href="/" wire:navigate class="inline-flex items-center justify-center gap-2 text-2xl font-extrabold text-indigo-900">
            <span>Portable Camp</span>
        </a>
        <p class="mt-3 text-sm text-gray-500">Buat akun untuk memesan container, menerima invoice, dan mengelola pesanan Anda.</p>
    </div>

    <div class="rounded-3xl bg-slate-50 p-8 shadow-lg ring-1 ring-black/5">
        <form wire:submit="register" class="space-y-5">
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                <x-text-input wire:model="name" id="name" class="mt-2 block w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-600 focus:ring-indigo-600" type="text" name="name" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                <x-text-input wire:model="email" id="email" class="mt-2 block w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-600 focus:ring-indigo-600" type="email" name="email" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                <x-text-input wire:model="password" id="password" class="mt-2 block w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-600 focus:ring-indigo-600" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">Konfirmasi Password</label>
                <x-text-input wire:model="password_confirmation" id="password_confirmation" class="mt-2 block w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-600 focus:ring-indigo-600" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
            </div>

            <button type="submit" class="flex w-full items-center justify-center rounded-full bg-indigo-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-800">
                Daftar Akun
            </button>
        </form>
    </div>

    <p class="text-center text-sm text-gray-500">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-indigo-700 hover:text-indigo-900" wire:navigate>Masuk</a>
    </p>
</div>
