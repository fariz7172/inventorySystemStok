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
        pastelBlue: '#AEC6CF',
        softMint: '#B3E5C8',
        palePeach: '#FFDAB9',
        pastelPink: '#F4C2C2',
        pastelYellow: '#FDFD96',
        pastelPurple: '#C3B1E1'
      }
    },
  },
  plugins: [],
}
