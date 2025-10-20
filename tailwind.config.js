import defaultTheme from 'tailwindcss/defaultTheme'
import tailwindcssPreset from 'tailwindcss/preset'

/** @type {import('tailwindcss').Config} */
export default {
  presets: [tailwindcssPreset], 
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php"
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Figtree', ...defaultTheme.fontFamily.sans],
      },
    },
  },
  plugins: [],
}
