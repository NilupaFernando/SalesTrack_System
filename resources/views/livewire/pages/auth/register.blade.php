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
    public string $phone = '';
    public string $role = 'user';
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
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:admin,user'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        // Role-based redirect
        if ($user->isAdmin()) {
            $this->redirect(route('admin.dashboard', absolute: false), navigate: true);
        } else {
            $this->redirect(route('user.dashboard', absolute: false), navigate: true);
        }
    }
};
 ?>

<div>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-extrabold text-gray-200 mb-2 drop-shadow-lg">Register</h2>
        <p class="text-gray-400 text-base">Create your account to get started.</p>
    </div>
    <form wire:submit="register" class="flex flex-col gap-6">
        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" class="text-gray-300" />
            <x-text-input wire:model="name" id="name"
                class="block mt-1 w-full bg-gray-900 text-gray-200 border-gray-700 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                type="text" name="name" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-gray-300" />
            <x-text-input wire:model="email" id="email"
                class="block mt-1 w-full bg-gray-900 text-gray-200 border-gray-700 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                type="email" name="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <!-- Phone -->
        <div>
            <x-input-label for="phone" :value="__('Phone')" class="text-gray-300" />
            <x-text-input wire:model="phone" id="phone"
                class="block mt-1 w-full bg-gray-900 text-gray-200 border-gray-700 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                type="text" name="phone" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2 text-red-400" />
        </div>

        <!-- Role -->
        <div>
            <x-input-label for="role" :value="__('Role')" class="text-gray-300" />
            <select id="role" name="role" wire:model="role"
                class="block mt-1 w-full bg-gray-900 text-gray-200 border-gray-700 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <option value="user" selected>User</option>
                <option value="admin">Admin</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2 text-red-400" />
        </div>

        <!-- Password -->
        <div class="relative">
            <x-input-label for="password" :value="__('Password')" class="text-gray-300" />
            <x-text-input wire:model="password" id="password"
                class="block mt-1 w-full bg-gray-900 text-gray-200 border-gray-700 rounded-lg focus:ring-blue-500 focus:border-blue-500 pr-10"
                type="password" name="password" required autocomplete="new-password" />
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
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <!-- Confirm Password -->
        <div class="relative">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-300" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation"
                class="block mt-1 w-full bg-gray-900 text-gray-200 border-gray-700 rounded-lg focus:ring-blue-500 focus:border-blue-500 pr-10"
                type="password" name="password_confirmation" required autocomplete="new-password" />
            <span
                id="togglePasswordConfirm"
                class="absolute top-8 right-3 cursor-pointer select-none flex items-center"
                style="height: 2rem;"
            >
                <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path id="eyeOpenConfirm" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0c0 5-4.477 9-10 9S2 17 2 12 6.477 3 12 3s10 4 10 9z" />
                    <path id="eyeClosedConfirm" style="display:none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3l18 18M9.88 9.88A3 3 0 0012 15a3 3 0 002.12-5.12M7.05 7.05A9.956 9.956 0 002 12c0 5 4.477 9 10 9a9.956 9.956 0 005.95-1.95M17.95 17.95A9.956 9.956 0 0022 12c0-5-4.477-9-10-9a9.956 9.956 0 00-5.95 1.95" />
                </svg>
            </span>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
        </div>

        <div class="flex flex-col md:flex-row items-center justify-between gap-3 mt-2">
            <div class="flex gap-2">
                <span class="text-gray-400 text-sm">{{ __('Already registered?') }}</span>
                <a class="ml-2 text-blue-400 hover:text-blue-600 font-semibold underline transition" href="{{ route('login') }}" wire:navigate>
                    {{ __('Sign In') }}
                </a>
            </div>
            <x-primary-button class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg shadow-lg border-2 border-blue-700 transition-all duration-200">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Password field toggle
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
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
    // Confirm password field toggle
    const passwordConfirmInput = document.getElementById('password_confirmation');
    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const eyeOpenConfirm = document.getElementById('eyeOpenConfirm');
    const eyeClosedConfirm = document.getElementById('eyeClosedConfirm');
    let visibleConfirm = false;
    if (togglePasswordConfirm) {
        togglePasswordConfirm.addEventListener('click', function () {
            visibleConfirm = !visibleConfirm;
            passwordConfirmInput.type = visibleConfirm ? 'text' : 'password';
            eyeOpenConfirm.style.display = visibleConfirm ? 'none' : '';
            eyeClosedConfirm.style.display = visibleConfirm ? '' : 'none';
        });
    }
});
</script>
