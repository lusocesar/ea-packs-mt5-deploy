// PWA Service Worker Registration
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/sw.js')
      .then((reg) => console.log('SW registered:', reg.scope))
      .catch((err) => console.log('SW registration failed:', err));
  });
}

// Hide bottom nav on scroll down, show on scroll up
let lastScroll = 0;
const bottomNav = document.getElementById('bottom-nav');
if (bottomNav) {
  window.addEventListener('scroll', () => {
    const current = window.scrollY;
    if (current > lastScroll && current > 100) {
      bottomNav.classList.add('translate-y-full');
    } else {
      bottomNav.classList.remove('translate-y-full');
    }
    lastScroll = current;
  });
}
