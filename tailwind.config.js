/** Tailwind scans these PHP files and keeps only the classes they use. */
module.exports = {
  content: ['./*.php', './inc/*.php'],
  theme: {
    extend: {
      colors: { ink: '#2b1f2e', plum: '#6d2e5b', blush: '#f7e9ee', cream: '#fffaf7' },
      fontFamily: { display: ['Georgia', 'serif'] },
    },
  },
};
