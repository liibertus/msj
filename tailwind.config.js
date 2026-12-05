import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
  content: ['./resources/**/*.blade.php', './resources/**/*.js'],
  theme: {
    extend: {
      colors: {
        ocean: { DEFAULT: '#073B43', deep: '#052E35' },
        coconut: { DEFAULT: '#F3E9D2', soft: '#FBF7EE' },
      },
      fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Phudu', 'sans-serif'] },
      boxShadow: { lift: '0 24px 70px rgba(7, 59, 67, .12)' },
    },
  },
  plugins: [forms],
};
