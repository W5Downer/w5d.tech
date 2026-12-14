/** Businesses.group — Tailwind 3.4 config (W5D design tokens). */
module.exports = {
  content: ['../index.html', '../site.js'],
  corePlugins: { preflight: true },
  theme: { extend: {
    colors: {
      ink:   { 950:'#070711', 900:'#0B0B18', 800:'#16163A', 700:'#1E1E4A' },
      brand: { 300:'#C4B5FD', 400:'#A78BFA', 500:'#8B5CF6', 600:'#6366F1' },
      sky2:  { 400:'#22D3EE', 500:'#06B6D4' },
      rose2: { 500:'#EC4899' }
    },
    fontFamily: {
      display: ['"Space Grotesk"', 'Inter', 'sans-serif'],
      sans:    ['Inter', '"Segoe UI"', 'sans-serif'],
      ar:      ['Cairo', '"Noto Sans Arabic"', 'sans-serif']
    },
    maxWidth: { site: '84rem' }
  } }
};
