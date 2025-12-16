/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                'port-primary': '#1a56db',
                'port-secondary': '#7e3af2',
                'port-success': '#0e9f6e',
                'port-warning': '#f59e0b',
                'port-danger': '#dc2626',
                'port-info': '#3f83f8',
            },
            fontFamily: {
                'sans': ['Inter', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [],
}