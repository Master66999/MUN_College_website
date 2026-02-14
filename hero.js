(function () {
  // Network Background Animation
  document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('networkCanvas');
    if (!canvas) return; // Safety check

    const ctx = canvas.getContext('2d');
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const maxDpr = 1.5;
    let dpr = Math.min(window.devicePixelRatio || 1, maxDpr);
    let rafId = null;
    let isRunning = false;
    let lastFrameTime = 0;

    // Network animation configuration
    const config = {
      baseNodeCount: 80,
      connectionDistance: 150,
      nodeSpeed: 0.5,
      lineWidth: 1,
      nodeSize: 2,
      lineOpacity: 0.3,
      maxFps: 30
    };

    let nodes = [];

    function resizeCanvas() {
      const width = canvas.offsetWidth;
      const height = canvas.offsetHeight;
      dpr = Math.min(window.devicePixelRatio || 1, maxDpr);
      canvas.width = Math.floor(width * dpr);
      canvas.height = Math.floor(height * dpr);
      canvas.style.width = width + 'px';
      canvas.style.height = height + 'px';
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function getNodeCount() {
      const area = canvas.offsetWidth * canvas.offsetHeight;
      const density = Math.min(1, area / (1280 * 720));
      const scaled = Math.floor(config.baseNodeCount * density);
      const mobileCap = window.innerWidth < 768 ? 40 : 80;
      return Math.max(25, Math.min(mobileCap, scaled));
    }

    function createNodes() {
      const count = getNodeCount();
      nodes = [];
      for (let i = 0; i < count; i++) {
        nodes.push({
          x: Math.random() * canvas.offsetWidth,
          y: Math.random() * canvas.offsetHeight,
          vx: (Math.random() - 0.5) * config.nodeSpeed,
          vy: (Math.random() - 0.5) * config.nodeSpeed,
          size: Math.random() * config.nodeSize + 1
        });
      }
    }

    function drawConnections() {
      ctx.lineWidth = config.lineWidth;
      const maxDist = config.connectionDistance;
      const maxDistSq = maxDist * maxDist;

      for (let i = 0; i < nodes.length; i++) {
        for (let j = i + 1; j < nodes.length; j++) {
          const dx = nodes[i].x - nodes[j].x;
          const dy = nodes[i].y - nodes[j].y;
          const distSq = dx * dx + dy * dy;

          if (distSq < maxDistSq) {
            const distance = Math.sqrt(distSq);
            const opacity = (1 - distance / maxDist) * config.lineOpacity;
            ctx.strokeStyle = `rgba(212, 175, 55, ${opacity})`;
            ctx.beginPath();
            ctx.moveTo(nodes[i].x, nodes[i].y);
            ctx.lineTo(nodes[j].x, nodes[j].y);
            ctx.stroke();
          }
        }
      }
    }

    function drawNodes() {
      ctx.fillStyle = '#d4af37';
      nodes.forEach(node => {
        ctx.beginPath();
        ctx.arc(node.x, node.y, node.size, 0, Math.PI * 2);
        ctx.fill();
      });
    }

    function updateNodes() {
      const width = canvas.offsetWidth;
      const height = canvas.offsetHeight;

      nodes.forEach(node => {
        node.x += node.vx;
        node.y += node.vy;

        if (node.x < 0 || node.x > width) node.vx *= -1;
        if (node.y < 0 || node.y > height) node.vy *= -1;

        node.x = Math.max(0, Math.min(width, node.x));
        node.y = Math.max(0, Math.min(height, node.y));
      });
    }

    function animate(timestamp) {
      if (!isRunning) return;

      const frameInterval = 1000 / config.maxFps;
      if (timestamp - lastFrameTime < frameInterval) {
        rafId = requestAnimationFrame(animate);
        return;
      }
      lastFrameTime = timestamp;

      ctx.clearRect(0, 0, canvas.offsetWidth, canvas.offsetHeight);
      updateNodes();
      drawConnections();
      drawNodes();
      rafId = requestAnimationFrame(animate);
    }

    function start() {
      if (prefersReducedMotion || isRunning) return;
      isRunning = true;
      rafId = requestAnimationFrame(animate);
    }

    function stop() {
      isRunning = false;
      if (rafId) {
        cancelAnimationFrame(rafId);
        rafId = null;
      }
    }

    resizeCanvas();
    createNodes();

    window.addEventListener('resize', function () {
      resizeCanvas();
      createNodes();
    });

    document.addEventListener('visibilitychange', function () {
      if (document.hidden) {
        stop();
      } else {
        start();
      }
    });

    const heroSection = canvas.closest('.hero-section') || canvas.parentElement;
    if ('IntersectionObserver' in window && heroSection) {
      const observer = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              start();
            } else {
              stop();
            }
          });
        },
        { threshold: 0.15 }
      );
      observer.observe(heroSection);
    } else {
      start();
    }
  });
})();