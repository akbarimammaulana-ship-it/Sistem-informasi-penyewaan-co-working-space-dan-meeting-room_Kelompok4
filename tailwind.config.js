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
                sans: ['"Plus Jakarta Sans"', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                forest: {
                    DEFAULT: '#3E5857',
                    dark: '#334A49',
                    deeper: '#2A3E3D',
                    light: '#54706F',
                },
                sage: {
                    DEFAULT: '#E2ECEB',
                    soft: '#EAF1F1',
                    border: '#D4E2E1',
                    muted: '#708786',
                },
                gold: {
                    DEFAULT: '#D59E34',
                    hover: '#C28C24',
                    light: '#FDF6E7',
                },
            },
        },
    },

    plugins: [forms],
};
