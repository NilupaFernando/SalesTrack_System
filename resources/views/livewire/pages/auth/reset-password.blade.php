<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;

        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div>
    <form wire:submit="resetPassword">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4 relative">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="password" id="password" class="block mt-1 w-full pr-10" type="password" name="password" required autocomplete="new-password" />
            <span id="togglePassword" class="absolute top-8 right-3 cursor-pointer select-none flex items-center" style="height: 2rem;">
                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path id="eyeOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0c0 5-4.477 9-10 9S2 17 2 12 6.477 3 12 3s10 4 10 9z" />
                    <path id="eyeClosed" style="display:none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3l18 18M9.88 9.88A3 3 0 0012 15a3 3 0 002.12-5.12M7.05 7.05A9.956 9.956 0 002 12c0 5 4.477 9 10 9a9.956 9.956 0 005.95-1.95M17.95 17.95A9.956 9.956 0 0022 12c0-5-4.477-9-10-9a9.956 9.956 0 00-5.95 1.95" />
                </svg>
            </span>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4 relative">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full pr-10"
                          type="password"
                          name="password_confirmation" required autocomplete="new-password" />
            <span id="togglePasswordConfirm" class="absolute top-8 right-3 cursor-pointer select-none flex items-center" style="height: 2rem;">
                <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path id="eyeOpenConfirm" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0c0 5-4.477 9-10 9S2 17 2 12 6.477 3 12 3s10 4 10 9z" />
                    <path id="eyeClosedConfirm" style="display:none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3l18 18M9.88 9.88A3 3 0 0012 15a3 3 0 002.12-5.12M7.05 7.05A9.956 9.956 0 002 12c0 5 4.477 9 10 9a9.956 9.956 0 005.95-1.95M17.95 17.95A9.956 9.956 0 0022 12c0-5-4.477-9-10-9a9.956 9.956 0 00-5.95 1.95" />
                </svg>
            </span>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Password field toggle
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

    // Confirm password field toggle
    const passwordConfirmInput = document.getElementById('password_confirmation');
    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const eyeIconConfirm = document.getElementById('eyeIconConfirm');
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
