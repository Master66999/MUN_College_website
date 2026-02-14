


(function () {
  const canvas = document.getElementById("globeCanvas");
  if (!canvas || !window.d3) return;

  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const enableIdleAnimation = true;
  const lowPower =
    (typeof navigator !== "undefined" && navigator.deviceMemory && navigator.deviceMemory <= 4) ||
    (typeof navigator !== "undefined" && navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 4) ||
    window.innerWidth < 900;

  const ctx = canvas.getContext("2d");
  canvas.style.touchAction = "none";

  const projection = d3.geoOrthographic().precision(0.5).clipAngle(90);
  const path = d3.geoPath(projection, ctx);
  const graticule = d3.geoGraticule10();

  let land = null;
  let continents = null;
  let rotation = [0, -15];
  let lastTime = 0;
  let lastFrameTime = 0;
  let frameInterval = 1000 / 30;
  let autoSpin = true;
  let arcClock = 0;
  let arcStep = 0.12;
  let maxDpr = 1.5;
  let activeRoutes = [];
  let isInView = true;
  let isRunning = false;
  let rafId = null;
  let scrollPauseTimer = null;

  const arcDurationMs = 1400;

  const baseRoutes = [
    { from: [-74.006, 40.7128], to: [2.3522, 48.8566] },
    { from: [139.6917, 35.6895], to: [-0.1276, 51.5072] },
    { from: [77.209, 28.6139], to: [103.8198, 1.3521] },
    { from: [-118.2437, 34.0522], to: [151.2093, -33.8688] },
    { from: [-43.1729, -22.9068], to: [18.4241, -33.9249] },
    { from: [37.6173, 55.7558], to: [116.4074, 39.9042] },
    { from: [28.9784, 41.0082], to: [55.2708, 25.2048] },
    { from: [-3.7038, 40.4168], to: [-58.3816, -34.6037] },
    { from: [-79.3832, 43.6532], to: [-99.1332, 19.4326] },
    { from: [151.2093, -33.8688], to: [174.7633, -36.8485] },
    { from: [3.3792, 6.5244], to: [36.8219, -1.2921] },
    { from: [90.4125, 23.8103], to: [100.5018, 13.7563] },
    { from: [12.4964, 41.9028], to: [31.2357, 30.0444] }
  ];

  const routes = baseRoutes.slice(0, 6).map((route, index) => ({
    ...route,
    length: 0.2 + (index % 3) * 0.08,
    speed: 0.7 + (index % 4) * 0.15,
    offset: index * 0.12
  }));

  function updateQuality(clientWidth, clientHeight) {
    const maxSide = Math.max(clientWidth, clientHeight);
    const area = clientWidth * clientHeight;

    if (!enableIdleAnimation || lowPower) {
      frameInterval = 1000 / 20;
      arcStep = 0.3;
      activeRoutes = routes.slice(0, 1);
      maxDpr = 1.0;
      return;
    }

    let targetFps = 30;
    let nextArcStep = 0.12;
    let routeCount = 3;
    let dprCap = 1.25;

    if (maxSide >= 900 || area >= 900 * 600) {
      targetFps = 24;
      nextArcStep = 0.16;
      routeCount = 2;
      dprCap = 1.1;
    }

    if (maxSide >= 1200 || area >= 1200 * 700) {
      targetFps = 20;
      nextArcStep = 0.2;
      routeCount = 2;
      dprCap = 1.0;
    }

    frameInterval = 1000 / targetFps;
    arcStep = nextArcStep;
    activeRoutes = routes.slice(0, routeCount);
    maxDpr = dprCap;
  }

  function resize() {
    const { clientWidth, clientHeight } = canvas;
    updateQuality(clientWidth, clientHeight);
    const dpr = Math.min(window.devicePixelRatio || 1, maxDpr);
    canvas.width = clientWidth * dpr;
    canvas.height = clientHeight * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const scale = Math.min(clientWidth, clientHeight) * 0.48;
    projection.translate([clientWidth / 2, clientHeight / 2]).scale(scale);
    draw();
  }

  function draw() {
    const { clientWidth, clientHeight } = canvas;
    ctx.clearRect(0, 0, clientWidth, clientHeight);

    ctx.beginPath();
    path({ type: "Sphere" });
    ctx.fillStyle = getVar("--ocean");
    ctx.fill();

    ctx.beginPath();
    path({ type: "Sphere" });
    ctx.strokeStyle = getVar("--sphere");
    ctx.lineWidth = 1;
    ctx.stroke();

    ctx.beginPath();
    path(graticule);
    ctx.strokeStyle = getVar("--graticule");
    ctx.lineWidth = 0.6;
    ctx.stroke();

    if (land) {
      ctx.beginPath();
      path(land);
      ctx.fillStyle = getVar("--land");
      ctx.fill();
    }

    if (continents && continents.length) {
      ctx.strokeStyle = getVar("--sphere");
      ctx.lineWidth = 0.8;
      ctx.globalAlpha = 0.9;
      continents.forEach((feature) => {
        ctx.beginPath();
        path(feature);
        ctx.stroke();
      });
      ctx.globalAlpha = 1;
    }
  }

  function drawArc(route, clock) {
    const progress = ((clock / arcDurationMs) * route.speed + route.offset) % 1;
    const start = Math.max(0, progress - route.length);
    const end = progress;
    const interpolate = d3.geoInterpolate(route.from, route.to);

    let hasPath = false;
    ctx.beginPath();
    for (let i = start; i <= end; i += arcStep) {
      const [lon, lat] = interpolate(i);
      const point = projection([lon, lat]);
      if (!point) continue;
      if (!hasPath) {
        ctx.moveTo(point[0], point[1]);
        hasPath = true;
      } else {
        ctx.lineTo(point[0], point[1]);
      }
    }

    if (hasPath) {
      ctx.strokeStyle = getVar("--arc");
      ctx.lineWidth = 1.5;
      ctx.globalAlpha = 0.35;
      ctx.shadowBlur = 0;
      ctx.stroke();
      ctx.globalAlpha = 1;
    }
  }

  function animate(timestamp) {
    if (!enableIdleAnimation) {
      stopAnimation();
      return;
    }
    if (prefersReducedMotion || document.hidden || !isInView) {
      stopAnimation();
      return;
    }

    if (!lastTime) lastTime = timestamp;
    if (timestamp - lastFrameTime < frameInterval) {
      rafId = requestAnimationFrame(animate);
      return;
    }
    lastFrameTime = timestamp;
    const delta = timestamp - lastTime;
    lastTime = timestamp;

    if (autoSpin) {
      rotation[0] += delta * 0.015;
    }

    arcClock += delta;

    projection.rotate(rotation);
    draw();
    activeRoutes.forEach((route) => drawArc(route, arcClock));
    rafId = requestAnimationFrame(animate);
  }

  function startAnimation() {
    if (!isRunning) {
      isRunning = true;
      lastTime = 0;
      lastFrameTime = 0;
      rafId = requestAnimationFrame(animate);
    }
  }

  function stopAnimation() {
    isRunning = false;
    if (rafId) {
      cancelAnimationFrame(rafId);
      rafId = null;
    }
  }

  function pauseOnScroll() {
    if (document.body) {
      document.body.classList.add("is-scrolling");
    }
    if (isRunning) {
      stopAnimation();
    }
    clearTimeout(scrollPauseTimer);
    scrollPauseTimer = setTimeout(() => {
      if (document.body) {
        document.body.classList.remove("is-scrolling");
      }
      if (!document.hidden && isInView && !prefersReducedMotion) {
        startAnimation();
      }
    }, 300);
  }

  function enableDrag() {
    let dragging = false;
    let last = null;

    canvas.addEventListener("pointerdown", (event) => {
      event.preventDefault();
      dragging = true;
      autoSpin = false;
      last = [event.clientX, event.clientY];
      canvas.setPointerCapture(event.pointerId);
      canvas.style.cursor = "grabbing";
    });

    canvas.addEventListener("pointermove", (event) => {
      if (!dragging) return;
      event.preventDefault();
      if (!dragging || !last) return;
      const dx = event.clientX - last[0];
      const dy = event.clientY - last[1];
      last = [event.clientX, event.clientY];

      rotation[0] += dx * 0.35;
      rotation[1] -= dy * 0.35;
      rotation[1] = Math.max(-90, Math.min(90, rotation[1]));

      projection.rotate(rotation);
      draw();
    });

    canvas.addEventListener("pointerup", (event) => {
      event.preventDefault();
      dragging = false;
      last = null;
      canvas.releasePointerCapture(event.pointerId);
      canvas.style.cursor = "grab";
      autoSpin = true;
    });

    canvas.addEventListener("pointercancel", () => {
      dragging = false;
      last = null;
      canvas.style.cursor = "grab";
      autoSpin = true;
    });

    canvas.addEventListener("pointerleave", () => {
      if (!dragging) return;
      dragging = false;
      last = null;
      canvas.style.cursor = "grab";
      autoSpin = true;
    });
  }

  function getVar(name) {
    return getComputedStyle(document.documentElement).getPropertyValue(name);
  }

  async function init() {
    try {
      const response = await fetch("globe.json");
      if (response.ok) {
        land = await response.json();
      }
    } catch (error) {
      land = null;
    }

    if (land && land.features && typeof d3.geoMerge === "function") {
      const groups = d3.group(land.features, (feature) => feature.properties?.continent || "Other");
      continents = Array.from(groups.values(), (features) => ({
        type: "Feature",
        properties: {},
        geometry: d3.geoMerge(features.map((feature) => feature.geometry))
      }));
    } else {
      continents = null;
    }
    resize();
    enableDrag();

    if (document.body && lowPower) {
      document.body.classList.add("reduced-effects");
    }

    if (!prefersReducedMotion && !lowPower && enableIdleAnimation) {
      startAnimation();
    } else {
      autoSpin = false;
      activeRoutes = [];
      draw();
    }

    const observerTarget = canvas;
    if ("IntersectionObserver" in window && observerTarget) {
      const observer = new IntersectionObserver((entries) => {
        isInView = entries[0]?.isIntersecting ?? true;
        if (isInView && !prefersReducedMotion) {
          startAnimation();
        } else {
          stopAnimation();
        }
      }, { threshold: 0.1 });
      observer.observe(observerTarget);
    }

    document.addEventListener("visibilitychange", () => {
      if (!document.hidden && !prefersReducedMotion) {
        startAnimation();
      } else {
        stopAnimation();
      }
    });
  }

  window.addEventListener("resize", resize);
  window.addEventListener("scroll", pauseOnScroll, { passive: true });
  init();
})();
