/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{js,ts,jsx,tsx}'],
  theme: {
    extend: {
      colors: {
        navy: '#001B44',
        'light-sky': '#E6F7FF',
        'footer-navy': '#000D21',
        brand: '#00AEEF',
      },
      fontFamily: {
        display: ['Outfit', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
