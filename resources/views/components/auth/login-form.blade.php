<?php

use Illuminate\Support\Facades\Route;

?>

<div class="flex flex-col gap-6">
    <x-auth-header
        :title="__('Log in to your account')"
        :description="__('Enter your username and password to continue')"
    />

    <!-- Session Status -->
    @if (session('status'))
        <div class="rounded-xl bg-forest-50 dark:bg-forest-700/20 border border-forest-200 dark:border-forest-600/40 p-4">
            <div class="flex gap-3 items-start">
                <svg class="w-5 h-5 text-forest-600 dark:text-forest-400 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <p class="text-sm text-forest-800 dark:text-forest-100">{{ session('status') }}</p>
            </div>
        </div>
    @endif

    <!-- Error Alert -->
    @if ($errors->any())
        <div class="rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-600/40 p-4">
            <div class="flex gap-3 items-start">
                <svg class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <div class="text-sm text-red-800 dark:text-red-100 space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('login.store') }}"
        class="flex flex-col gap-5"
    >
        @csrf

        <!-- Username -->
        <flux:field>
            <flux:label for="username" class="text-brand-700 dark:text-amber-50 font-medium">
                {{ __('Username') }}
            </flux:label>
            <flux:input
                name="username"
                type="text"
                required
                autofocus
                autocomplete="username"
                :placeholder="__('Enter your username')"
                :value="old('username')"
                icon="user"
                class="border-brand-200 dark:border-brand-700 bg-white/50 dark:bg-brand-800/30 focus:border-amber-500 dark:focus:border-amber-400 hover:border-brand-300 dark:hover:border-brand-600 transition-colors"
            />
            <flux:error name="username" />
        </flux:field>

        <!-- Password -->
        <flux:field>
            <div class="flex items-center justify-between gap-2">
                <flux:label for="password" class="text-brand-700 dark:text-amber-50 font-medium">
                    {{ __('Password') }}
                </flux:label>
                @if (Route::has('password.request'))
                    <flux:link
                        href="{{ route('password.request') }}"
                        wire:navigate
                        class="text-xs font-medium text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors"
                    >
                        {{ __('Forgot?') }}
                    </flux:link>
                @endif
            </div>
            <flux:input
                name="password"
                type="password"
                required
                autocomplete="current-password"
                :placeholder="__('Enter your password')"
                icon="lock-closed"
                viewable
                class="border-brand-200 dark:border-brand-700 bg-white/50 dark:bg-brand-800/30 focus:border-amber-500 dark:focus:border-amber-400 hover:border-brand-300 dark:hover:border-brand-600 transition-colors"
            />
            <flux:error name="password" />
        </flux:field>

        <!-- Remember & Submit -->
        <div class="flex items-center justify-between gap-4 pt-2">
            <flux:checkbox
                name="remember"
                label="{{ __('Remember me') }}"
                checked="{{ old('remember') }}"
                class="text-amber-600 dark:text-amber-400"
            />

            <flux:button
                variant="primary"
                type="submit"
                class="bg-linear-to-r from-brand-600 to-amber-600 hover:from-brand-700 hover:to-amber-700 dark:from-amber-600 dark:to-amber-500 dark:hover:from-amber-500 dark:hover:to-amber-400 shadow-lg shadow-brand-600/20 dark:shadow-amber-600/20 transition-all duration-200 font-medium"
            >
                <span>{{ __('Log in') }}</span>
            </flux:button>
        </div>
    </form>

    <!-- Sign Up Link -->
    @if (Route::has('register'))
        <div class="pt-2 text-center">
            <p class="text-sm text-brand-600 dark:text-amber-100/70">
                {{ __('Don\'t have an account?') }}
                <flux:link
                    href="{{ route('register') }}"
                    wire:navigate
                    class="font-semibold text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors"
                >
                    {{ __('Sign up') }}
                </flux:link>
            </p>
        </div>
    @endif
</div>
