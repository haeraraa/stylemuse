import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                serif: ['"Playfair Display"', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                muse: {
                    // Broken white tones
                    base: '#FBF9F6',
                    card: '#FFFFFF',
                    warm: '#F7F2EE',
                    sand: '#F2ECE4',
                    border: '#E8E1D9',
                    'border-light': '#F0EBE5',

                    // Espresso & Brown accents
                    espresso: '#332A26',
                    'espresso-dark': '#241D1A',
                    chocolate: '#3C322C',
                    tan: '#8C6D58',
                    camel: '#A67C52',
                    caramel: '#C29871',

                    // Soft Rose & Pink accents
                    rose: '#C48B96',
                    'rose-dark': '#9E5B68',
                    'rose-light': '#FBF3F5',
                    'rose-border': '#E8CFD4',

                    // Typography
                    noir: '#231D1A',
                    charcoal: '#423A36',
                    muted: '#8A7E77',
                    ash: '#A89E97',

                    // Status
                    sage: '#EAF0E8',
                    'sage-dark': '#4A6B53',
                },
            },
            boxShadow: {
                subtle: '0 2px 10px rgba(51, 42, 38, 0.04)',
                card: '0 4px 20px rgba(51, 42, 38, 0.06)',
            },
        },
    },

    plugins: [forms],
};
