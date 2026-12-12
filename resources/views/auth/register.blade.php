<x-guest-layout>
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <!-- Left Column: High-Fashion Editorial Image Showcase -->
        <div class="hidden lg:relative lg:flex flex-col justify-between p-12 bg-[#2D2622] text-white overflow-hidden">
            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?q=80&w=1400&auto=format&fit=crop"
                 alt="StyleMuse Editorial Register"
                 class="absolute inset-0 w-full h-full object-cover object-top opacity-85">
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/30"></div>

            <div class="relative z-10">
                <a href="{{ url('/') }}" class="inline-block">
                    <span class="font-serif-luxury text-3xl font-bold tracking-tight text-white">
                        StyleMuse<span class="text-[#C48B96]">.</span>
                    </span>
                </a>
            </div>

            <div class="relative z-10 space-y-2 max-w-md">
                <span class="text-[11px] uppercase tracking-[0.25em] text-stone-300 font-semibold block">
                    Curated Elegance &bull; Perfect Fit
                </span>
                <h1 class="font-serif-luxury text-4xl sm:text-5xl font-bold text-white leading-tight">
                    Dress with confidence, every day.
                </h1>
            </div>
        </div>

        <!-- Right Column: Registration Form -->
        <div class="flex flex-col justify-between p-8 sm:p-14 lg:p-20 bg-[#FBF9F6] min-h-screen">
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

            <div class="w-full max-w-sm mx-auto my-auto space-y-6">
                <div class="space-y-2">
                    <span class="text-[11px] uppercase tracking-[0.25em] font-semibold text-[#8C6D58] block">
                        Create Your Account
                    </span>
                    <h2 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#332A26]">
                        Join StyleMuse
                    </h2>
                    <p class="text-xs text-[#8A7E77] font-light leading-relaxed">
                        Start your personalized fashion journey with AI style curation.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Full Name -->
                    <div class="space-y-1.5">
                        <label for="name" class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36]">
                            Full Name
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                               placeholder="Jane Doe"
                               class="block w-full border-[#E8E1D9] bg-white text-xs py-3 px-3.5 focus:border-[#332A26] focus:ring-[#332A26] transition text-[#231D1A]" />
                        <x-input-error :messages="$errors->get('name')" class="text-xs text-rose-600 mt-1" />
                    </div>

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label for="email" class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36]">
                            Email Address
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                               placeholder="you@example.com"
                               class="block w-full border-[#E8E1D9] bg-white text-xs py-3 px-3.5 focus:border-[#332A26] focus:ring-[#332A26] transition text-[#231D1A]" />
                        <x-input-error :messages="$errors->get('email')" class="text-xs text-rose-600 mt-1" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-1.5">
                        <label for="password" class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36]">
                            Password
                        </label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                               placeholder="Minimum 8 characters"
                               class="block w-full border-[#E8E1D9] bg-white text-xs py-3 px-3.5 focus:border-[#332A26] focus:ring-[#332A26] transition text-[#231D1A]" />
                        <x-input-error :messages="$errors->get('password')" class="text-xs text-rose-600 mt-1" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-[10px] uppercase tracking-[0.2em] font-bold text-[#423A36]">
                            Confirm Password
                        </label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                               placeholder="Repeat your password"
                               class="block w-full border-[#E8E1D9] bg-white text-xs py-3 px-3.5 focus:border-[#332A26] focus:ring-[#332A26] transition text-[#231D1A]" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="text-xs text-rose-600 mt-1" />
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-3.5 px-4 bg-[#332A26] hover:bg-[#241D1A] text-white text-xs uppercase tracking-[0.2em] font-medium transition duration-200">
                            <span>Create Account</span>
                            <span>&rarr;</span>
                        </button>
                    </div>

                    <div class="pt-4 text-center text-xs text-[#8A7E77] border-t border-[#F0EBE5]">
                        Already registered?
                        <a href="{{ route('login') }}" class="font-semibold text-[#332A26] hover:text-[#8C6D58] underline underline-offset-2 ml-1">
                            Log in
                        </a>
                    </div>
                </form>
            </div>

            <div class="text-center text-[11px] text-[#A89E97] pt-8">
                &copy; {{ date('Y') }} StyleMuse. Personal style, reimagined.
            </div>
        </div>
    </div>
</x-guest-layout>
