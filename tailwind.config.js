/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // Brand Colors
                primary: {
                    DEFAULT: '#00B140',
                    50: '#e6fff0',
                    100: '#b3ffd1',
                    200: '#80ffb3',
                    300: '#4dff94',
                    400: '#1aff75',
                    500: '#00B140',
                    600: '#009933',
                    700: '#007326',
                    800: '#004d1a',
                    900: '#00260d',
                },
                accent: {
                    DEFAULT: '#FF6A13',
                    50: '#fff4ed',
                    100: '#ffe4d4',
                    200: '#ffc9a8',
                    300: '#ffa871',
                    400: '#ff8038',
                    500: '#FF6A13',
                    600: '#f04d06',
                    700: '#c73907',
                    800: '#9e2f0e',
                    900: '#7f2a0f',
                },
                dark: {
                    DEFAULT: '#333333',
                    50: '#f7f7f7',
                    100: '#e3e3e3',
                    200: '#c8c8c8',
                    300: '#a4a4a4',
                    400: '#818181',
                    500: '#666666',
                    600: '#515151',
                    700: '#434343',
                    800: '#333333',
                    900: '#1a1a1a',
                    950: '#0d0d0d',
                },
                light: '#F7F7F7',
            },
            fontFamily: {
                sans: ['Helvetica Neue', 'Arial', 'system-ui', 'sans-serif'],
                display: ['Helvetica Neue', 'Arial', 'sans-serif'],
            },
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                'gradient-conic': 'conic-gradient(from 180deg at 50% 50%, var(--tw-gradient-stops))',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
};
