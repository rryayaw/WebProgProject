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
    // Tailwind is available for one-off utilities (tw-...). Its theme points
    // at the design tokens in resources/css/tokens.css, so utilities and
    // components can never drift apart.
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Barlow Condensed"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                ink: 'var(--gt-bg)',
                surface: {
                    1: 'var(--gt-surface-1)',
                    2: 'var(--gt-surface-2)',
                    3: 'var(--gt-surface-3)',
                },
                line: 'var(--gt-border)',
                ember: 'var(--gt-accent)',
                muted: 'var(--gt-text-muted)',
                subtle: 'var(--gt-text-subtle)',
                status: {
                    wishlist: 'var(--gt-status-wishlist)',
                    playing: 'var(--gt-status-playing)',
                    finished: 'var(--gt-status-finished)',
                    dropped: 'var(--gt-status-dropped)',
                },
            },
            borderRadius: {
                sm: '6px',
                DEFAULT: '10px',
                lg: '16px',
            },
        },
    },
    plugins: [],
};
