/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        lunivo: {
          green:        '#1D9E75',
          'green-dark': '#0F6E56',
          'green-light':'#E1F5EE',
          blue:         '#378ADD',
          'blue-dark':  '#185FA5',
          'blue-light': '#E6F1FB',
          amber:        '#EF9F27',
          'amber-dark': '#854F0B',
          'amber-light':'#FAEEDA',
          dark:         '#0d1117',
          'dark-2':     '#161b22',
          'dark-3':     '#21262d',
        }
      },
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
      },
      borderRadius: {
        'xl':  '1rem',
        '2xl': '1.25rem',
      },
      boxShadow: {
        'soft':       '0 2px 15px -3px rgba(0,0,0,0.07), 0 10px 20px -2px rgba(0,0,0,0.04)',
        'glow-green': '0 0 20px rgba(29,158,117,0.15)',
        'glow-blue':  '0 0 20px rgba(55,138,221,0.15)',
      }
    },
  },
  plugins: [],
}