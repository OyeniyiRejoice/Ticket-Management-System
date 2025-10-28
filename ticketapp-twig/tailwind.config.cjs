/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./templates/**/*.twig",
    "./templates/**/*.html.twig",
    "./index.php",
    "./*.php",
    "./assets/**/*.css"
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}
