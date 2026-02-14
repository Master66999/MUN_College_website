/**
 * Load Framer Motion and mount PCU MUN 2026 Hero Section
 */
import('https://esm.sh/framer-motion@11').then(function (mod) {
  window.Motion = { motion: mod.motion };
  var rootEl = document.getElementById('hero-root');
  if (rootEl && window.React && window.ReactDOM) {
    var createRoot = window.ReactDOM.createRoot;
    if (createRoot) {
      createRoot(rootEl).render(React.createElement(window.HeroSection));
    } else {
      window.ReactDOM.render(React.createElement(window.HeroSection), rootEl);
    }
  }
}).catch(function (err) {
  console.warn('Framer Motion failed to load, rendering hero without animations:', err);
  if (window.HeroSection) {
    var rootEl = document.getElementById('hero-root');
    if (rootEl && window.ReactDOM) {
      var createRoot = window.ReactDOM.createRoot;
      if (createRoot) {
        createRoot(rootEl).render(React.createElement(window.HeroSection));
      } else {
        window.ReactDOM.render(React.createElement(window.HeroSection), rootEl);
      }
    }
  }
});
