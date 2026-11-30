@php
    $verifiedEmail = session('verified_email') ?? ($errors->has('password') ? old('email') : null);
@endphp

<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Sleek Ferrari-Inspired Heading -->
    <div class="mb-8">
        <h2 class="text-3xl sm:text-4xl font-black uppercase tracking-tight"
            style="color: var(--text-primary); letter-spacing: -0.02em;">
            RESET PASSWORD
        </h2>
        <p class="text-xs sm:text-sm mt-1.5 font-medium" style="color: var(--text-secondary);">
            @if ($verifiedEmail)
                Email verified! Enter and confirm your new password below.
            @else
                Enter your registered email address to verify your account and set a new password.
            @endif
        </p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email"
                   class="block text-[11px] font-extrabold uppercase tracking-widest mb-2"
                   style="color: var(--text-secondary);">
                Email Address
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none" style="color: var(--text-muted);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ $verifiedEmail ?? old('email') }}"
                    required
                    {{ $verifiedEmail ? 'readonly' : 'autofocus' }}
                    autocomplete="email"
                    placeholder="e.g. jared@autosupply.test"
                    class="w-full pl-11 pr-4 py-3 rounded-xl text-sm font-medium transition-all"
                    style="background: var(--bg-elevated); border: 1px solid {{ $verifiedEmail ? '#22c55e' : 'var(--border)' }}; color: var(--text-primary); outline: none; {{ $verifiedEmail ? 'opacity: 0.85;' : '' }}"
                    onfocus="this.style.borderColor='var(--brand)'; this.style.boxShadow='0 0 0 3px var(--brand-glow)';"
                    onblur="this.style.borderColor='{{ $verifiedEmail ? '#22c55e' : 'var(--border)' }}'; this.style.boxShadow='none';"
                >
            </div>
            @if ($verifiedEmail)
                <p class="mt-1.5 text-xs font-semibold flex items-center" style="color: #22c55e;">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Account found! You can now update your password.
                </p>
            @endif
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs font-semibold" style="color: #ef4444;" />
        </div>

        @if ($verifiedEmail)
            <!-- New Password -->
            <div>
                <label for="password"
                       class="block text-[11px] font-extrabold uppercase tracking-widest mb-2"
                       style="color: var(--text-secondary);">
                    New Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none" style="color: var(--text-muted);">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autofocus
                        autocomplete="new-password"
                        placeholder="••••••••••••"
                        class="w-full pl-11 pr-4 py-3 rounded-xl text-sm font-medium transition-all"
                        style="background: var(--bg-elevated); border: 1px solid var(--border); color: var(--text-primary); outline: none;"
                        onfocus="this.style.borderColor='var(--brand)'; this.style.boxShadow='0 0 0 3px var(--brand-glow)';"
                        onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none';"
                    >
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs font-semibold" style="color: #ef4444;" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation"
                       class="block text-[11px] font-extrabold uppercase tracking-widest mb-2"
                       style="color: var(--text-secondary);">
                    Confirm New Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none" style="color: var(--text-muted);">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••••••"
                        class="w-full pl-11 pr-4 py-3 rounded-xl text-sm font-medium transition-all"
                        style="background: var(--bg-elevated); border: 1px solid var(--border); color: var(--text-primary); outline: none;"
                        onfocus="this.style.borderColor='var(--brand)'; this.style.boxShadow='0 0 0 3px var(--brand-glow)';"
                        onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none';"
                    >
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs font-semibold" style="color: #ef4444;" />
            </div>
        @endif

        <!-- Ferrari Crimson CTA Button -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full py-3.5 px-6 rounded-xl font-black text-sm uppercase tracking-widest text-white transition-all duration-200 cursor-pointer flex items-center justify-center space-x-2 shadow-lg"
                    style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); box-shadow: 0 4px 25px rgba(220, 38, 38, 0.45);"
                    onmouseover="this.style.boxShadow='0 6px 30px rgba(220, 38, 38, 0.65)'; this.style.transform='translateY(-1px)';"
                    onmouseout="this.style.boxShadow='0 4px 25px rgba(220, 38, 38, 0.45)'; this.style.transform='translateY(0)';"
            >
                <span>{{ $verifiedEmail ? 'UPDATE PASSWORD' : 'VERIFY EMAIL' }}</span>
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>

        <!-- Back to Login Link -->
        <div class="text-center pt-4 border-t" style="border-color: var(--border);">
            <span class="text-xs" style="color: var(--text-muted);">Remembered your password?</span>
            <a class="text-xs font-extrabold ml-1 uppercase tracking-wider transition hover:underline"
               style="color: var(--brand);"
               href="{{ route('login') }}">
                Back to Login
            </a>
        </div>
    </form>
</x-guest-layout>
