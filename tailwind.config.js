/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./public/*.php",
    "./public/**/*.php",
    "./resources/views/**/*.php",
    "./app/Controllers/**/*.php",
    "./public/assets/js/**/*.js"
  ],
  theme: {
    screens: {
      'xs': '375px',
      'sm': '640px',
      'md': '768px',
      'lg': '1024px',
      'xl': '1280px',
      '2xl': '1536px',
    },
    extend: {
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        heading: ['Montserrat', 'Inter', 'sans-serif'],
        mono: ['JetBrains Mono', 'SFMono-Regular', 'Consolas', 'monospace'],
      },
      colors: {
        'hvu-red': '#BE1E2D',
        'hvu-gold': '#FFD700',
        'hvu-blue': '#0066FF',
        'hvu-blue-dark': '#0050CC',
        'hvu-navy': '#1e3a8a',
        'hvu-navy-dark': '#0f2766',
        'hvu-accent': '#E11D48',
      },
      minHeight: {
        'dvh': '100dvh',
      },
      height: {
        'dvh': '100dvh',
      }
    },
  },
  plugins: [],
}
