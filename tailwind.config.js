import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    // Prefix Tailwind classes (tw-flex, tw-mt-4, ...) so they never clash
    // with Bootstrap class names such as .collapse or .container.
    prefix: 'tw-',
    // Bootstrap already ships its own CSS reset (Reboot).
    corePlugins: {
        preflight: false,
    },

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [],
};
