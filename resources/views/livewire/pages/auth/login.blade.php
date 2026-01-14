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

        $user = auth()->user();

        if ($user->isAdmin()) {
            $this->redirect(route('admin.dashboard', absolute: false), navigate: true);
        } else {
            $this->redirect(route('user.dashboard', absolute: false), navigate: true);
        }
    }
}; ?>

<div>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-extrabold text-gray-200 mb-2 drop-shadow-lg">Sign In</h2>
        <p class="text-gray-400 text-base">Welcome back! Please enter your credentials.</p>
    </div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="flex flex-col gap-6">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-gray-300" />
            <x-text-input wire:model="form.email" id="email"
                class="block mt-1 w-full bg-gray-900 text-gray-200 border-gray-700 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2 text-red-400" />
        </div>

        <!-- Password -->
        <div class="relative">
            <x-input-label for="password" :value="__('Password')" class="text-gray-300" />
            <x-text-input
                wire:model="form.password"
                id="password"
                class="block mt-1 w-full bg-gray-900 text-gray-200 border-gray-700 rounded-lg focus:ring-blue-500 focus:border-blue-500 pr-10"
                type="password"
                name="password"
                required autocomplete="current-password"
            />
            <span
                id="togglePassword"
                class="absolute top-8 right-3 cursor-pointer select-none flex items-center"
                style="height: 2rem;"
            >
                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path id="eyeOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0c0 5-4.477 9-10 9S2 17 2 12 6.477 3 12 3s10 4 10 9z" />
                    <path id="eyeClosed" style="display:none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3l18 18M9.88 9.88A3 3 0 0012 15a3 3 0 002.12-5.12M7.05 7.05A9.956 9.956 0 002 12c0 5 4.477 9 10 9a9.956 9.956 0 005.95-1.95M17.95 17.95A9.956 9.956 0 0022 12c0-5-4.477-9-10-9a9.956 9.956 0 00-5.95 1.95" />
                </svg>
            </span>
            <x-input-error :messages="$errors->get('form.password')" class="mt-2 text-red-400" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input wire:model="form.remember" id="remember" type="checkbox" class="rounded dark:bg-gray-900 border-gray-700 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
            <span class="ms-2 text-sm text-gray-400">{{ __('Remember me') }}</span>
        </div>

        <div class="flex flex-col md:flex-row items-center justify-between gap-3 mt-2">
            <div class="flex gap-2">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-400 hover:text-blue-400 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" href="{{ route('password.request') }}" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>
            <x-primary-button >
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    let visible = false;

    if (togglePassword) {
        togglePassword.addEventListener('click', function () {
            visible = !visible;
            passwordInput.type = visible ? 'text' : 'password';
            eyeOpen.style.display = visible ? 'none' : '';
            eyeClosed.style.display = visible ? '' : 'none';
        });
    }
});
</script>
