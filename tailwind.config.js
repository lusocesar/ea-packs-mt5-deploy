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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', 'Georgia', 'serif'],
                mono: ['JetBrains Mono', 'monospace'],
            },
            colors: {
                void: {
                    DEFAULT: '#0a0a0f',
                    light: '#111118',
                    lighter: '#1a1a24',
                },
                abyss: {
                    DEFAULT: '#111118',
                    light: '#1a1a2e',
                },
                amber: {
                    DEFAULT: '#c9a84c',
                    light: '#dcc078',
                    dark: '#a0853a',
                },
                blood: {
                    DEFAULT: '#8b1a1a',
                    light: '#a82a2a',
                },
                bone: {
                    DEFAULT: '#e8e0d0',
                    dark: '#c4bba8',
                    muted: '#9a9280',
                },
                ash: {
                    DEFAULT: '#7a7568',
                    light: '#9a9588',
                    dark: '#5a5548',
                },
            },
            backgroundImage: {
                'topo': "url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23c9a84c\" fill-opacity=\"0.03\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')",
            },
            animation: {
                'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'glow': 'glow 2s ease-in-out infinite alternate',
            },
            keyframes: {
                glow: {
                    '0%': { boxShadow: '0 0 5px rgba(201, 168, 76, 0.3)' },
                    '100%': { boxShadow: '0 0 20px rgba(201, 168, 76, 0.6), 0 0 40px rgba(201, 168, 76, 0.2)' },
                },
            },
        },
    },

    plugins: [forms],
};
