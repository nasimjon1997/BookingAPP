/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'system-ui', 'sans-serif'],
            },
            backdropBlur: {
                xs: '2px',
            },
            animation: {
                'gradient-shift': 'gradient-shift 15s ease infinite',
                'flip-in': 'flip-in 0.6s ease-out',
            }
        },
    },
    plugins: [],
}
