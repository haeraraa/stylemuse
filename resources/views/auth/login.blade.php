<x-guest-layout>
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <!-- Left Column: High-Fashion Editorial Image Showcase -->
        <div class="hidden lg:relative lg:flex flex-col justify-between p-12 bg-[#2D2622] text-white overflow-hidden">
            <!-- Background Editorial Photo with subtle overlay -->
            <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1400&auto=format&fit=crop"
                 alt="StyleMuse Editorial"
                 class="absolute inset-0 w-full h-full object-cover object-top opacity-85">
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/30"></div>

            <!-- Top Left: StyleMuse. -->
            <div class="relative z-10">
                <a href="{{ url('/') }}" class="inline-block">
                    <span class="font-serif-luxury text-3xl font-bold tracking-tight text-white">
                        StyleMuse<span class="text-[#C48B96]">.</span>
                    </span>
                </a>
            </div>

            <!-- Bottom Left: Editorial Statement -->
            <div class="relative z-10 space-y-2 max-w-md">
                <span class="text-[11px] uppercase tracking-[0.25em] text-stone-300 font-semibold block">
                    Personal Style, Reimagined
                </span>
                <h1 class="font-serif-luxury text-4xl sm:text-5xl font-bold text-white leading-tight">
                    Your style, curated.
                </h1>
            </div>
        </div>

        <!-- Right Column: Minimalist Broken-White Login Form -->
        <div class="flex flex-col justify-between p-8 sm:p-14 lg:p-20 bg-[#FBF9F6] min-h-screen">
            <!-- Mobile Brand Bar -->
            <div class="flex lg:hidden justify-between items-center pb-6">
                <a href="{{ url('/') }}">
                    <span class="font-serif-luxury text-2xl font-bold text-[#332A26]">
                        StyleMuse<span class="text-[#C48B96]">.</span>
                    </span>
                </a>
                <a href="{{ url('/') }}" class="text-xs text-[#8A7E77] hover:text-[#332A26]">
                    &larr; Beranda
                </a>
            </div>

            <!-- Center Form Container -->
            <div class="w-full max-w-sm mx-auto my-auto space-y-8">
                <div class="space-y-2">
                    <span class="text-[11px] uppercase tracking-[0.25em] font-semibold text-[#8C6D58] block">
                        Welcome to StyleMuse
                    </span>
                    <h2 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#332A26]">
                        Welcome Back
                    </h2>
                    <p class="text-xs text-[#8A7E77] font-light leading-relaxed">
                        Log in to discover outfits picked just for you.
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="text-xs text-[#8C6D58]" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label for="email" class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36]">
                            Email Address
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               placeholder="you@example.com"
                               class="block w-full border-[#E8E1D9] bg-white text-xs py-3 px-3.5 focus:border-[#332A26] focus:ring-[#332A26] transition text-[#231D1A]" />
                        <x-input-error :messages="$errors->get('email')" class="text-xs text-rose-600 mt-1" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-1.5" x-data="{ show: false }">
                        <label for="password" class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36]">
                            Password
                        </label>
                        <div class="relative">
                            <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                                   placeholder="Enter your password"
                                   class="block w-full border-[#E8E1D9] bg-white text-xs py-3 px-3.5 pr-10 focus:border-[#332A26] focus:ring-[#332A26] transition text-[#231D1A]" />
                            <button type="button" @click="show = !show" class="absolute right-3 top-3 text-[#8A7E77] hover:text-[#332A26] text-xs focus:outline-none">
                                <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="text-xs text-rose-600 mt-1" />
                    </div>

                    <!-- Remember me & Forgot Password -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="border-[#E8E1D9] text-[#332A26] focus:ring-[#332A26] rounded-sm" name="remember">
                            <span class="ms-2 text-xs text-[#8A7E77]">Remember me</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-xs text-[#8A7E77] hover:text-[#332A26] transition underline underline-offset-2" href="{{ route('password.request') }}">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button: Clean Espresso Brown (Image 2 style) -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-3.5 px-4 bg-[#332A26] hover:bg-[#241D1A] text-white text-xs uppercase tracking-[0.2em] font-medium transition duration-200">
                            <span>Login</span>
                            <span>&rarr;</span>
                        </button>
                    </div>

                    <!-- Register link -->
                    <div class="pt-4 text-center text-xs text-[#8A7E77] border-t border-[#F0EBE5]">
                        Don't have an account yet?
                        <a href="{{ route('register') }}" class="font-semibold text-[#332A26] hover:text-[#8C6D58] underline underline-offset-2 ml-1">
                            Sign up
                        </a>
                    </div>
                </form>
            </div>

            <!-- Footer Note -->
            <div class="text-center text-[11px] text-[#A89E97] pt-8">
                &copy; {{ date('Y') }} StyleMuse. Personal style, reimagined.
            </div>
        </div>
    </div>
</x-guest-layout>
