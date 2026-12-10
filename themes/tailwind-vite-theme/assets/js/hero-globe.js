/**
 * Animated connectivity globe for the page hero (template-parts/circuit-hero.php).
 *
 * A slowly rotating 3D sphere of dots. Arcs rise off the surface and travel from
 * one dot to another: each arc grows from its start dot, lands on its target with
 * a small ripple, then retracts behind its head. Blues only. Drawn with the 2D
 * canvas API; loaded directly by WordPress, like main.js.
 *
 * Progressive enhancement: the still image hero-globe.png stays visible until the
 * first frame draws. Users who prefer reduced motion get a single still frame.
 * The animation pauses while the hero is off-screen or the tab is hidden.
 */
(function () {
  const canvas = document.querySelector("[data-hero-globe]");
  if (!canvas) return;

  const fallback = canvas.parentElement.querySelector("[data-hero-globe-fallback]");
  const ctx = canvas.getContext("2d");
  if (!ctx) return;

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  // Palette (blues only), as RGB.
  const DOT = [105, 155, 247]; // #699bf7 sky-blue
  const ARC = [23, 84, 237]; // #1754ed
  const GLOW = [120, 170, 255]; // #78aaff

  const TILT = 0.38; // forward tilt of the globe, radians
  const SPIN = 0.12; // rotation speed, radians per second
  const CAMERA = 3.2; // camera distance in globe radii (perspective strength)
  const MAX_ARCS = 9; // arcs on screen at once
  const ARC_SEGMENTS = 28; // smoothness of each arc

  let width = 0;
  let height = 0;
  let radius = 0;
  let centreX = 0;
  let centreY = 0;
  let points = [];
  let arcs = [];

  const rgba = (c, a) => `rgba(${c[0]},${c[1]},${c[2]},${a})`;
  const clamp01 = (v) => Math.min(1, Math.max(0, v));
  const ease = (v) => (v < 0.5 ? 2 * v * v : 1 - Math.pow(-2 * v + 2, 2) / 2);

  // Evenly spread points on a unit sphere (Fibonacci lattice).
  function makePoints(count) {
    const golden = Math.PI * (3 - Math.sqrt(5));
    const result = [];
    for (let i = 0; i < count; i++) {
      const y = 1 - ((i + 0.5) / count) * 2;
      const r = Math.sqrt(1 - y * y);
      const theta = golden * i;
      result.push([Math.cos(theta) * r, y, Math.sin(theta) * r]);
    }
    return result;
  }

  // Rotate a point on the globe, tilt it, and project it to the canvas.
  // Returns [x, y, depth 0 (back)..1 (front), perspective scale].
  function project(v, angle) {
    const cosA = Math.cos(angle);
    const sinA = Math.sin(angle);
    const x = v[0] * cosA - v[2] * sinA;
    const z0 = v[0] * sinA + v[2] * cosA;
    const y = v[1] * Math.cos(TILT) - z0 * Math.sin(TILT);
    const z = v[1] * Math.sin(TILT) + z0 * Math.cos(TILT);
    const scale = CAMERA / (CAMERA - z);
    const len = Math.hypot(v[0], v[1], v[2]);
    return [centreX + x * radius * scale, centreY - y * radius * scale, clamp01((z / len + 1) / 2), scale];
  }

  // Point along the arc from a to b (s = 0..1), lifted above the surface mid-way.
  function arcPoint(arc, s) {
    const a = points[arc.a];
    const b = points[arc.b];
    const w = arc.omega;
    const k1 = Math.sin((1 - s) * w) / Math.sin(w);
    const k2 = Math.sin(s * w) / Math.sin(w);
    const lift = 1 + 0.14 * w * Math.sin(Math.PI * s);
    return [(a[0] * k1 + b[0] * k2) * lift, (a[1] * k1 + b[1] * k2) * lift, (a[2] * k1 + b[2] * k2) * lift];
  }

  // New arc between two dots a moderate distance apart.
  function spawnArc(now) {
    const a = Math.floor(Math.random() * points.length);
    for (let tries = 0; tries < 40; tries++) {
      const b = Math.floor(Math.random() * points.length);
      const p = points[a];
      const q = points[b];
      const dot = p[0] * q[0] + p[1] * q[1] + p[2] * q[2];
      const omega = Math.acos(Math.min(1, Math.max(-1, dot)));
      if (omega > 0.35 && omega < 1.4) {
        arcs.push({ a, b, omega, start: now, duration: 2200 + Math.random() * 1400 });
        return;
      }
    }
  }

  function resize() {
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    width = canvas.clientWidth;
    height = canvas.clientHeight;
    if (!width || !height) return false;
    const w = Math.round(width * dpr);
    const h = Math.round(height * dpr);
    if (canvas.width !== w || canvas.height !== h) {
      canvas.width = w;
      canvas.height = h;
    }
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    // The hero clips the bottom of the canvas, so the globe sits in its upper part.
    radius = Math.min(height * 0.41, width * 0.34);
    centreX = width * 0.6;
    centreY = height * 0.42;

    const count = Math.round(Math.min(620, Math.max(220, radius * 2.6)));
    if (count !== points.length) {
      points = makePoints(count);
      arcs = [];
    }
    return true;
  }

  function drawDots(angle) {
    for (const p of points) {
      const [x, y, depth, scale] = project(p, angle);
      ctx.fillStyle = rgba(DOT, 0.12 + 0.78 * depth);
      ctx.beginPath();
      ctx.arc(x, y, (0.7 + 1.3 * depth) * scale, 0, Math.PI * 2);
      ctx.fill();
    }
  }

  function ripple(x, y, progress) {
    ctx.strokeStyle = rgba(ARC, 0.8 * (1 - progress));
    ctx.lineWidth = 1.2;
    ctx.beginPath();
    ctx.arc(x, y, 2 + 10 * progress, 0, Math.PI * 2);
    ctx.stroke();
  }

  function drawArc(arc, now, angle) {
    const t = (now - arc.start) / arc.duration;
    const head = ease(clamp01(t / 0.55));
    const tail = ease(clamp01((t - 0.45) / 0.55));

    // Ripple as the arc leaves its start dot.
    if (t < 0.25) {
      const [x, y] = project(points[arc.a], angle);
      ripple(x, y, t / 0.25);
    }

    // The arc itself, fainter where it passes behind the globe.
    if (head > tail) {
      ctx.lineWidth = 1.6;
      ctx.lineCap = "round";
      let prev = project(arcPoint(arc, tail), angle);
      for (let i = 1; i <= ARC_SEGMENTS; i++) {
        const s = tail + ((head - tail) * i) / ARC_SEGMENTS;
        const next = project(arcPoint(arc, s), angle);
        ctx.strokeStyle = rgba(ARC, 0.2 + 0.8 * ((prev[2] + next[2]) / 2));
        ctx.beginPath();
        ctx.moveTo(prev[0], prev[1]);
        ctx.lineTo(next[0], next[1]);
        ctx.stroke();
        prev = next;
      }

      // Glowing head while it travels.
      if (t < 0.6) {
        const [x, y, depth] = project(arcPoint(arc, head), angle);
        ctx.fillStyle = rgba(GLOW, 0.18 * (0.4 + 0.6 * depth));
        ctx.beginPath();
        ctx.arc(x, y, 7, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = rgba(ARC, 0.5 + 0.5 * depth);
        ctx.beginPath();
        ctx.arc(x, y, 2.4, 0, Math.PI * 2);
        ctx.fill();
      }
    }

    // Landing: ripple, then the target dot stays lit until the arc has retracted.
    if (t >= 0.55) {
      const [x, y, depth] = project(points[arc.b], angle);
      if (t < 0.85) ripple(x, y, (t - 0.55) / 0.3);
      ctx.fillStyle = rgba(ARC, (0.4 + 0.6 * depth) * (1 - clamp01((t - 0.85) / 0.15)));
      ctx.beginPath();
      ctx.arc(x, y, 2.6, 0, Math.PI * 2);
      ctx.fill();
    }

    return t < 1;
  }

  function render(now, angle) {
    ctx.clearRect(0, 0, width, height);
    drawDots(angle);
    arcs = arcs.filter((arc) => drawArc(arc, now, angle));
    if (fallback && fallback.style.display !== "none") fallback.style.display = "none";
  }

  // --- Animation control -------------------------------------------------------

  let visible = false;
  let frameId = 0;
  let elapsed = 0; // animation time in ms, paused while hidden
  let last = 0;

  function loop(now) {
    elapsed += Math.min(now - last, 100); // avoid a jump after a long frame
    last = now;
    if (resize()) {
      if (arcs.length < MAX_ARCS && Math.random() < 0.05) spawnArc(elapsed);
      render(elapsed, (elapsed / 1000) * SPIN);
    }
    frameId = requestAnimationFrame(loop);
  }

  // Reduced motion: one still frame with several arcs part-way through.
  function drawStill() {
    if (!resize()) return;
    const now = 100000;
    arcs = [];
    for (let i = 0; i < MAX_ARCS; i++) spawnArc(now);
    for (const arc of arcs) arc.start = now - arc.duration * (0.3 + Math.random() * 0.25);
    render(now, 0.6);
  }

  function update() {
    cancelAnimationFrame(frameId);
    frameId = 0;
    if (!visible || document.hidden) return;
    if (reduceMotion.matches) {
      drawStill();
    } else {
      last = performance.now();
      frameId = requestAnimationFrame(loop);
    }
  }

  // The canvas is hidden below md (display: none never intersects), so nothing runs on phones.
  new IntersectionObserver((entries) => {
    visible = entries[0].isIntersecting;
    update();
  }).observe(canvas);

  new ResizeObserver(() => {
    if (visible && reduceMotion.matches) drawStill();
  }).observe(canvas);

  document.addEventListener("visibilitychange", update);
  reduceMotion.addEventListener("change", update);
})();
