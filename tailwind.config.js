import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: ['selector', '[data-theme="dark"]'],

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                body: ['"Red Hat Text"', ...defaultTheme.fontFamily.sans],
                display: ['"Red Hat Display"', ...defaultTheme.fontFamily.sans],
            },
            // How curved the corners are
            borderRadius: {
                md: '0.875rem', // buttons
                lg: '0.875rem', // form fields, messages
                xl: '1.25rem', // admin boxes
                box: '1.25rem', // photo, map devices, cards
            },
            // The values for dark and light mode are in resources/css/app.css
            colors: Object.fromEntries(
                ['night', 'panel', 'device', 'line', 'signal', 'mist', 'ink', 'ok', 'warn', 'bad'].map((name) => [
                    name,
                    `rgb(var(--${name}) / <alpha-value>)`,
                ]),
            ),
        },
    },

    plugins: [forms],
};
