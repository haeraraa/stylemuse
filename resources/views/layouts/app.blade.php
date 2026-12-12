<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'StyleMuse') }} — Personal Style, Reimagined</title>

        <!-- Fonts: Figtree + Playfair Display for Sophisticated Minimal Editorial Aesthetic -->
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
        <div class="min-h-screen flex flex-col bg-[#FBF9F6]">
            <!-- Minimal Announcement Bar -->
            <div class="bg-[#F7F2EE] border-b border-[#E8E1D9] text-[#8C6D58] text-[11px] uppercase tracking-[0.2em] py-2 px-4 text-center font-medium">
                Personal Style Curation &bull; Content-Based Recommendation &bull; Free Shipping
            </div>

            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-[#FBF9F6] border-b border-[#E8E1D9]">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <!-- Minimal Editorial Footer -->
            <footer class="bg-white border-t border-[#E8E1D9] text-xs text-[#8A7E77] mt-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                        <div class="space-y-1 text-center md:text-left">
                            <span class="font-serif-luxury text-xl font-bold tracking-tight text-[#332A26]">StyleMuse.</span>
                            <p class="text-xs text-[#8A7E77]">Personal style, reimagined. Intelligent curation based on body shape and undertone.</p>
                        </div>
                        <div class="flex flex-wrap justify-center gap-6 text-[11px] uppercase tracking-wider text-[#423A36] font-medium">
                            <a href="{{ route('shop.index') }}" class="hover:text-[#8C6D58] transition">Shop</a>
                            <a href="{{ route('fashion-profile.edit') }}" class="hover:text-[#8C6D58] transition">Fashion Profile</a>
                            <a href="{{ route('orders.index') }}" class="hover:text-[#8C6D58] transition">Orders</a>
                        </div>
                    </div>
                    <div class="border-t border-[#F0EBE5] mt-8 pt-6 flex flex-col sm:flex-row justify-between items-center text-[11px] text-[#A89E97] gap-3">
                        <div>&copy; {{ date('Y') }} StyleMuse. All rights reserved.</div>
                        <div>Crafted with precision &bull; Broken White, Warm Brown &amp; Rose Palette</div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
