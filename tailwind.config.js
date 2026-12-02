/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.jsx", // <-- TAMBAHKAN INI
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}