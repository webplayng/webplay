// Runs before the page is drawn, so a saved dark mode never flashes white.
try { if (localStorage.getItem('theme') === 'dark') document.documentElement.dataset.theme = 'dark'; } catch (e) {}
