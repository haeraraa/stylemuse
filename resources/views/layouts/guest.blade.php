<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'StyleMuse') }} — Personal Style, Reimagined</title>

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
    <body class="font-sans antialiased bg-[#FBF9F6] text-[#231D1A] h-full selection:bg-[#F2ECE4] selection:text-[#332A26]">
        <div class="min-h-screen flex flex-col justify-between">
            {{ $slot }}
        </div>
    </body>
</html>
