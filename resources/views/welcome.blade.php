<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>StyleMuse. — Personal Style, Reimagined</title>

        <!-- Fonts: Figtree + Playfair Display for Minimal Editorial Aesthetic -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700|playfair-display:400,500,600,700,400i&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .font-serif-luxury {
                font-family: 'Playfair Display', Georgia, serif;
            }
            ::selection {
                background-color: #F2ECE4;
                color: #332A26;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#FBF9F6] text-[#231D1A] selection:bg-[#F2ECE4] selection:text-[#332A26]">
        <!-- Top Announcement Bar -->
        <div class="bg-[#F7F2EE] border-b border-[#E8E1D9] text-[#8C6D58] text-[11px] uppercase tracking-[0.2em] py-2 px-4 text-center font-medium">
            Personal Style Curation &bull; Content-Based Recommendation &bull; Free Shipping
        </div>

        <!-- Header -->
        <header class="bg-white/95 backdrop-blur-md border-b border-[#E8E1D9] sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <a href="{{ url('/') }}" class="group">
                    <span class="font-serif-luxury text-3xl font-bold tracking-tight text-[#332A26] group-hover:text-[#8C6D58] transition-colors">
                        StyleMuse<span class="text-[#C48B96]">.</span>
                    </span>
                </a>

                <nav class="flex items-center gap-6">
                    <a href="{{ route('shop.index') }}" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                        Collection
                    </a>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 bg-[#332A26] text-white text-xs uppercase tracking-[0.15em] font-medium hover:bg-[#241D1A] transition">
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-[#332A26] text-white text-xs uppercase tracking-[0.15em] font-medium hover:bg-[#241D1A] transition">
                                Dashboard &rarr;
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-xs uppercase tracking-[0.15em] font-medium text-[#423A36] hover:text-[#332A26] transition">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-[#332A26] text-white text-xs uppercase tracking-[0.15em] font-medium hover:bg-[#241D1A] transition">
                            Sign Up
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        <!-- Editorial Hero Section (Inspired by Image 2 Editorial Visual) -->
        <section class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <span class="text-[11px] uppercase tracking-[0.25em] font-semibold text-[#8C6D58] block">
                        Personal Style, Reimagined
                    </span>
                    <h1 class="font-serif-luxury text-4xl sm:text-6xl font-normal text-[#231D1A] leading-[1.15]">
                        Dress with confidence in garments made for your silhouette.
                    </h1>
                    <p class="text-sm sm:text-base text-[#8A7E77] leading-relaxed font-light max-w-lg">
                        An intelligent wardrobe curator using Content-Based Filtering to match body shapes, torso proportions, and skin undertones with garment silhouettes.
                    </p>
                    <div class="pt-4 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('shop.index') }}" class="px-8 py-3.5 bg-[#332A26] hover:bg-[#241D1A] text-white text-xs uppercase tracking-[0.2em] font-medium text-center transition">
                            Explore Collection &rarr;
                        </a>
                        @auth
                            <a href="{{ route('fashion-profile.edit') }}" class="px-8 py-3.5 border border-[#332A26] text-[#332A26] hover:bg-[#332A26] hover:text-white text-xs uppercase tracking-[0.2em] font-medium text-center transition">
                                Calibrate Fashion Profile
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="px-8 py-3.5 border border-[#332A26] text-[#332A26] hover:bg-[#332A26] hover:text-white text-xs uppercase tracking-[0.2em] font-medium text-center transition">
                                Start Style Profile
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Editorial Photo (Matching Image 2 Aesthetic) -->
                <div class="lg:col-span-6 relative">
                    <div class="aspect-[4/5] bg-[#F7F2EE] border border-[#E8E1D9] overflow-hidden relative shadow-subtle">
                        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1200&auto=format&fit=crop"
                             alt="StyleMuse Lookbook"
                             class="w-full h-full object-cover object-top filter contrast-105">
                        <div class="absolute bottom-6 left-6 right-6 p-4 bg-white/90 backdrop-blur-sm border border-[#E8E1D9] text-xs">
                            <span class="text-[9px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">Lookbook 2025</span>
                            <span class="font-serif-luxury font-bold text-[#332A26] text-sm">Tailored Linen &amp; Silk Essentials</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Content-Based Filtering Explained Simply -->
        <section class="py-16 bg-[#F7F2EE] border-y border-[#E8E1D9]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mx-auto text-center space-y-2 mb-12">
                    <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">Intelligent Styling</span>
                    <h2 class="font-serif-luxury text-3xl font-bold text-[#231D1A]">How Our Recommendation Works</h2>
                    <p class="text-xs text-[#8A7E77]">Mathematical feature mapping between your biometric attributes and garment tags.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white border border-[#E8E1D9] p-8 space-y-3">
                        <span class="font-serif-luxury text-2xl font-bold text-[#8C6D58] block">01</span>
                        <h3 class="font-serif-luxury text-lg font-bold text-[#231D1A]">Silhouette Analysis</h3>
                        <p class="text-xs text-[#575253] leading-relaxed font-light">
                            Analyzes body shape (Hourglass, Triangle, Inverted Triangle, Rectangle, Apple) and torso length to prioritize flattering hemlines and necklines.
                        </p>
                    </div>

                    <div class="bg-white border border-[#E8E1D9] p-8 space-y-3">
                        <span class="font-serif-luxury text-2xl font-bold text-[#8C6D58] block">02</span>
                        <h3 class="font-serif-luxury text-lg font-bold text-[#231D1A]">Undertone Colorimetry</h3>
                        <p class="text-xs text-[#575253] leading-relaxed font-light">
                            Matches warm, cool, or neutral skin undertones to ensure garments illuminate your natural complexion without washing it out.
                        </p>
                    </div>

                    <div class="bg-white border border-[#E8E1D9] p-8 space-y-3">
                        <span class="font-serif-luxury text-2xl font-bold text-[#8C6D58] block">03</span>
                        <h3 class="font-serif-luxury text-lg font-bold text-[#231D1A]">Content-Based Vector Match</h3>
                        <p class="text-xs text-[#575253] leading-relaxed font-light">
                            Calculates similarity scores in real-time, sorting the highest matching pieces to the top of your dashboard and search queries.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Category Grid -->
        <section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-baseline mb-10 pb-3 border-b border-[#E8E1D9]">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#8C6D58] block">Wardrobe</span>
                    <h2 class="font-serif-luxury text-3xl font-bold text-[#231D1A] mt-0.5">Explore by Category</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="text-xs text-[#8C6D58] hover:text-[#332A26] font-semibold underline underline-offset-4">
                    View All &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ([
                    ['slug' => 'dresses', 'name' => 'Dresses & Gowns', 'desc' => 'A-Line & Wrap Silhouettes'],
                    ['slug' => 'tops-blouses', 'name' => 'Tops & Blouses', 'desc' => 'Satin Silk & Linen'],
                    ['slug' => 'outerwear', 'name' => 'Blazers & Outerwear', 'desc' => 'Tailored Wool & Tweed'],
                    ['slug' => 'skirts', 'name' => 'Pants & Skirts', 'desc' => 'High-Waisted & Pleated'],
                ] as $cat)
                    <a href="{{ route('shop.index', ['category' => $cat['slug']]) }}"
                       class="bg-white border border-[#E8E1D9] hover:border-[#332A26] p-6 text-center space-y-2 transition group">
                        <h3 class="font-serif-luxury font-normal text-base text-[#231D1A] group-hover:text-[#8C6D58] transition">
                            {{ $cat['name'] }}
                        </h3>
                        <p class="text-[11px] text-[#8A7E77]">{{ $cat['desc'] }}</p>
                        <span class="text-[10px] uppercase tracking-wider font-semibold text-[#332A26] block pt-2">
                            Explore &rarr;
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-white border-t border-[#E8E1D9] text-xs text-[#8A7E77] py-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="space-y-1 text-center md:text-left">
                    <span class="font-serif-luxury text-xl font-bold tracking-tight text-[#332A26]">StyleMuse.</span>
                    <p class="text-xs text-[#8A7E77]">Personal style, reimagined. Intelligent curation based on body shape and undertone.</p>
                </div>
                <div class="text-[11px] text-[#A89E97]">
                    &copy; {{ date('Y') }} StyleMuse. All rights reserved.
                </div>
            </div>
        </footer>
    </body>
</html>
