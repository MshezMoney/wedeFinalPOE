/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './app/**/*.{js,jsx,ts,tsx}',
    './components/**/*.{js,jsx,ts,tsx}'
  ],
  theme: {
    extend: {
      colors: {
        surface: '#111111',
        panel: '#181818',
        accent: '#A3E635',
        accent2: '#EF4444',
        accent3: '#DC2626',
        peach: '#FCA58D',
        border: '#2A2A2A'
      },
      boxShadow: {
        glow: '0 0 30px rgba(163, 230, 53, 0.15)',
        panel: '0 16px 60px rgba(0,0,0,0.45)'
      }
    }
  },
  plugins: []
};
