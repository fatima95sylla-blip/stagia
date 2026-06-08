/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                serif: ['Playfair Display', 'serif'],
            },
            colors: {
                stagia: {
                    50: '#f0f7f4',
                    100: '#dcede4',
                    200: '#b9dbc9',
                    300: '#8cc3a8',
                    400: '#5a8f7b',
                    500: '#3d7a64',
                    600: '#2d624f',
                    700: '#254f41',
                    800: '#1f4036',
                    900: '#1a3530',
                },
                dark: {
                    800: '#1a1d1e',
                    900: '#121515',
                    950: '#0d0f10',
                }
            }
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
};