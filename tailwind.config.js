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
        'peak-blue': '#1A365D',   // Deep Blue
        'powder-white': '#F7FAFC', // Snow White
        'lodge-amber': '#D69E2E', // Golden Amber
        'night-frost': '#2D3748', // Text Gray
      },
    },
  },
  plugins: [],
}
