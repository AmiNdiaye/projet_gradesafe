import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#135bec',
                    50: '#eef4ff',
                    100: '#dbe6ff',
                    400: '#4f85f1',
                    500: '#135bec',
                    600: '#1049c2',
                    700: '#0d3a9b',
                },
                'surface-light': '#ffffff',
                'surface-dark': '#1a2234',
                'background-light': '#f6f6f8',
                'background-dark': '#101622',
                'border-light': '#e7ebf3',
                'border-dark': '#1f2a3d',
                'muted-light': '#4c669a',
                'muted-dark': '#9ca3af',
                'ink-light': '#0d121b',
                'ink-dark': '#ffffff',
            },
            fontFamily: {
                sans: ['Lexend', ...defaultTheme.fontFamily.sans],
                display: ['Lexend', 'sans-serif'],
            },
            borderRadius: {
                DEFAULT: '0.25rem',
                lg: '0.5rem',
                xl: '0.75rem',
            },
        },
    },

    plugins: [forms],
};
