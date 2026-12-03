/**
 * Homepage hero: the three students from the EEA seal on a winners' podium, the gold star above
 * them and confetti in the brand colours. Plain three.js (no framework), built into assets/podium.js.
 * Pauses off-screen, stays still for reduced motion, and shows the seal if WebGL is missing.
 */
import * as THREE from "three";
import { RoundedBoxGeometry } from "three/examples/jsm/geometries/RoundedBoxGeometry.js";

const C = { blue: "#0072BC", orange: "#F7941D", magenta: "#EC008C", purple: "#662D91", gold: "#F7B21D", silver: "#C9CEDB", bronze: "#D98A4E" };
const easeOutBack = (t) => { const c1 = 1.5, c3 = c1 + 1; return 1 + c3 * Math.pow(t - 1, 3) + c1 * Math.pow(t - 1, 2); };
const clamp01 = (t) => Math.min(1, Math.max(0, t));
const lerp = (a, b, t) => a + (b - a) * t;

/** Seeded random numbers (mulberry32), so the confetti looks the same each visit. */
function rng(seed) {
  let a = seed >>> 0;
  return () => {
    a |= 0; a = (a + 0x6d2b79f5) | 0;
    let t = Math.imul(a ^ (a >>> 15), 1 | a);
    t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
    return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
  };
}

function hasWebGL() {
  try { const c = document.createElement("canvas"); return !!(c.getContext("webgl2") || c.getContext("webgl")); } catch { return false; }
}

function figure(color, armsUp) {
  const g = new THREE.Group();
  const mat = new THREE.MeshStandardMaterial({ color, roughness: 0.3, metalness: 0.05 });
  const body = new THREE.Mesh(new THREE.CapsuleGeometry(0.24, 0.42, 8, 24), mat);
  body.position.y = 0.5; body.castShadow = true; g.add(body);
  const head = new THREE.Mesh(new THREE.SphereGeometry(0.2, 32, 32), mat);
  head.position.y = 1.17; head.castShadow = true; g.add(head);
  if (armsUp) for (const side of [-1, 1]) {
    const arm = new THREE.Mesh(new THREE.CapsuleGeometry(0.07, 0.44, 6, 16), mat);
    arm.position.set(side * 0.36, 1.02, 0); arm.rotation.z = side * -0.55; arm.castShadow = true; g.add(arm);
  }
  g.position.y = 0.06;
  const wrap = new THREE.Group(); wrap.add(g); return wrap;
}

function step({ x, height, rim, figureColor, delay, armsUp }) {
  const root = new THREE.Group(); root.position.x = x;
  const block = new THREE.Group();
  const body = new THREE.Mesh(new RoundedBoxGeometry(1.25, height, 1.25, 4, 0.08), new THREE.MeshPhysicalMaterial({ color: "#EEF0FB", roughness: 0.28, clearcoat: 0.6, clearcoatRoughness: 0.25 }));
  body.position.y = height / 2; body.castShadow = body.receiveShadow = true; block.add(body);
  const metal = new THREE.MeshStandardMaterial({ color: rim, roughness: 0.25, metalness: 0.75 });
  const cap = new THREE.Mesh(new RoundedBoxGeometry(1.3, 0.09, 1.3, 3, 0.04), metal);
  cap.position.y = height + 0.02; cap.castShadow = true; block.add(cap);
  const band = new THREE.Mesh(new RoundedBoxGeometry(1.27, 0.06, 1.27, 3, 0.025), metal);
  band.position.y = 0.16; block.add(band);
  root.add(block);
  const person = figure(figureColor, armsUp); person.position.y = height; root.add(person);
  return { root, update(t, intro, reduced) {
    const a = intro(delay, 0.9), p = intro(delay + 0.45, 0.7);
    block.position.y = lerp(-height - 1.2, 0, easeOutBack(a));
    person.scale.setScalar(Math.max(0.001, easeOutBack(p)));
    person.position.y = height + (reduced ? 0 : Math.sin(t * 1.6 + x) * 0.03 * p);
  } };
}

function star() {
  const shape = new THREE.Shape();
  for (let i = 0; i < 10; i++) {
    const r = i % 2 === 0 ? 0.36 : 0.15, a = (i / 10) * Math.PI * 2 + Math.PI / 2;
    i === 0 ? shape.moveTo(Math.cos(a) * r, Math.sin(a) * r) : shape.lineTo(Math.cos(a) * r, Math.sin(a) * r);
  }
  shape.closePath();
  const geo = new THREE.ExtrudeGeometry(shape, { depth: 0.1, bevelEnabled: true, bevelThickness: 0.05, bevelSize: 0.035, bevelSegments: 4 });
  geo.center();
  const mesh = new THREE.Mesh(geo, new THREE.MeshStandardMaterial({ color: C.gold, emissive: C.orange, emissiveIntensity: 0.35, roughness: 0.2, metalness: 0.9 }));
  mesh.castShadow = true; mesh.position.y = 3.75;
  return mesh;
}

function confetti() {
  const COUNT = 160, colors = [C.orange, C.blue, C.magenta, C.purple, C.gold, "#ffffff"], r = rng(2027);
  const mesh = new THREE.InstancedMesh(new THREE.PlaneGeometry(0.09, 0.15), new THREE.MeshStandardMaterial({ side: THREE.DoubleSide, roughness: 0.5, metalness: 0.2 }), COUNT);
  const pieces = Array.from({ length: COUNT }, (_, i) => ({ x: (r() - 0.5) * 9, y: r() * 7 + 1, z: (r() - 0.5) * 4 - 0.5, speed: 0.35 + r() * 0.55, sway: r() * Math.PI * 2, spin: (r() - 0.5) * 6, color: colors[i % colors.length] }));
  const color = new THREE.Color();
  pieces.forEach((p, i) => mesh.setColorAt(i, color.set(p.color)));
  const dummy = new THREE.Object3D();
  return { mesh, update(t, dt, reduced) {
    pieces.forEach((p, i) => {
      if (!reduced) { p.y -= p.speed * Math.min(dt, 0.05); if (p.y < -0.5) { p.y = 7.5; p.x = (Math.random() - 0.5) * 9; } }
      dummy.position.set(p.x + Math.sin(t * 0.8 + p.sway) * 0.25, p.y, p.z);
      dummy.rotation.set(t * p.spin * 0.5 + p.sway, t * p.spin + p.sway, p.sway);
      dummy.updateMatrix(); mesh.setMatrixAt(i, dummy.matrix);
    });
    mesh.instanceMatrix.needsUpdate = true;
  } };
}

function mount(box) {
  if (!hasWebGL()) {
    const img = document.createElement("img");
    img.src = box.dataset.fallback; img.alt = ""; img.className = "absolute inset-0 m-auto w-1/2 opacity-90";
    box.appendChild(img); return;
  }
  const mq = window.matchMedia("(prefers-reduced-motion: reduce)");
  let reduced = mq.matches;
  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: "high-performance" });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.75));
  renderer.shadowMap.enabled = true; renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  renderer.domElement.setAttribute("aria-hidden", "true");
  renderer.domElement.style.cssText = "position:absolute;inset:0;width:100%;height:100%";
  box.appendChild(renderer.domElement);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 100);
  scene.add(new THREE.AmbientLight(0xffffff, 0.55));
  const sun = new THREE.DirectionalLight(0xffffff, 2.2); sun.position.set(3, 7, 5); sun.castShadow = true; sun.shadow.mapSize.set(1024, 1024); scene.add(sun);
  const pl1 = new THREE.PointLight(C.blue, 18, 12); pl1.position.set(-4, 2.5, 2); scene.add(pl1);
  const pl2 = new THREE.PointLight(C.magenta, 18, 12); pl2.position.set(4, 2, 2); scene.add(pl2);
  const spot = new THREE.SpotLight("#fff4e0", 60, 0, 0.45, 0.8); spot.position.set(0, 9, 2); spot.castShadow = true; scene.add(spot);

  const stage = new THREE.Group(); scene.add(stage);
  const podium = new THREE.Group(); podium.position.y = -1.6; stage.add(podium);
  const steps = [
    step({ x: -1.32, height: 1.05, rim: C.silver, figureColor: C.orange, delay: 0.15 }),
    step({ x: 0, height: 1.6, rim: C.gold, figureColor: C.blue, delay: 0, armsUp: true }),
    step({ x: 1.32, height: 0.7, rim: C.bronze, figureColor: C.magenta, delay: 0.3 }),
  ];
  steps.forEach((s) => podium.add(s.root));
  const theStar = star(); podium.add(theStar);
  const floor = new THREE.Mesh(new THREE.PlaneGeometry(12, 12), new THREE.ShadowMaterial({ color: 0x05061f, opacity: 0.45 }));
  floor.rotation.x = -Math.PI / 2; floor.position.y = 0.001; floor.receiveShadow = true; podium.add(floor);
  const bits = confetti(); stage.add(bits.mesh);

  const pointer = { x: 0, y: 0 };
  window.addEventListener("pointermove", (e) => { pointer.x = (e.clientX / window.innerWidth) * 2 - 1; pointer.y = -(e.clientY / window.innerHeight) * 2 + 1; }, { passive: true });

  function resize() {
    const w = box.clientWidth, h = Math.max(1, box.clientHeight);
    renderer.setSize(w, h, false);
    const aspect = w / h;
    camera.aspect = aspect;
    camera.position.set(0, 1.5, aspect < 1.1 ? 8.2 * Math.min(1.9, 1.1 / aspect) : 8.2);
    camera.lookAt(0, 0.35, 0);
    camera.updateProjectionMatrix();
  }
  new ResizeObserver(resize).observe(box); resize();

  const clock = new THREE.Clock();
  let start = null, visible = true, raf = 0;
  const intro = (delay, duration) => (reduced ? 1 : clamp01((clock.elapsedTime - start - delay) / duration));

  function frame() {
    const dt = clock.getDelta(), t = clock.elapsedTime;
    if (start === null) start = t;
    steps.forEach((s) => s.update(t, intro, reduced));
    const st = intro(1.6, 1.1), e = easeOutBack(st);
    theStar.position.y = lerp(6, 3.75, e) + (reduced ? 0 : Math.sin(t * 1.2) * 0.08);
    theStar.scale.setScalar(Math.max(0.001, e));
    if (!reduced) theStar.rotation.y += dt * (0.9 + (1 - st) * 6);
    bits.update(t, dt, reduced);
    const idle = reduced ? 0 : Math.sin(t * 0.25) * 0.12;
    stage.rotation.y = lerp(stage.rotation.y, -0.35 + (reduced ? 0 : pointer.x * 0.35) + idle, 0.05);
    stage.rotation.x = lerp(stage.rotation.x, reduced ? 0 : -pointer.y * 0.08, 0.05);
    renderer.render(scene, camera);
    if (visible && !reduced) raf = requestAnimationFrame(frame);
  }
  const run = () => { cancelAnimationFrame(raf); raf = requestAnimationFrame(frame); };
  new IntersectionObserver(([en]) => { visible = en.isIntersecting; if (visible) run(); }, { threshold: 0.05 }).observe(box);
  mq.addEventListener("change", () => { reduced = mq.matches; run(); });
  run();
}

document.querySelectorAll("[data-podium]").forEach(mount);
