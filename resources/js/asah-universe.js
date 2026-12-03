/* A real, optional Three.js atmosphere behind the ASAH hero.
   Never blocks content or interactions; WebP imagery and CSS remain the fallback. */
import * as THREE from 'three';

let activeUniverse = [];

export function unmountUniverse() {
    activeUniverse.forEach((stop) => stop());
    activeUniverse = [];
}

function makeUniverse(host) {
    if (!host || typeof WebGLRenderingContext === 'undefined') return null;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            alpha: true,
            antialias: window.devicePixelRatio <= 1.5,
            powerPreference: 'low-power',
        });
    } catch {
        return null;
    }

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 50);
    camera.position.set(0, 0, 11.5);

    const parent = new THREE.Group();
    scene.add(parent);

    const lights = [
        new THREE.AmbientLight(0xf1e9ff, 2),
        new THREE.PointLight(0xb9efff, 28, 22),
        new THREE.PointLight(0xffa4ec, 32, 22),
    ];
    lights[1].position.set(-5, 4, 6);
    lights[2].position.set(4, -3, 4);
    scene.add(...lights);

    const colours = [0x4f83fc, 0xef5f9b, 0xffa44b, 0xffdf64, 0x64dba8, 0xd8d1ff];
    const geometries = [
        new THREE.TetrahedronGeometry(0.9, 0),
        new THREE.OctahedronGeometry(0.76, 0),
        new THREE.IcosahedronGeometry(0.69, 0),
    ];
    const pieces = [];

    colours.forEach((colour, index) => {
        const material = new THREE.MeshStandardMaterial({
            color: colour,
            metalness: 0.32,
            roughness: 0.22,
            flatShading: true,
            transparent: true,
            opacity: 0.81,
            emissive: colour,
            emissiveIntensity: 0.13,
            side: THREE.DoubleSide,
        });
        const shard = new THREE.Mesh(geometries[index % geometries.length], material);
        const angle = index * Math.PI / 3;
        const radius = index % 2 ? 3.1 : 2.65;
        shard.position.set(Math.cos(angle) * radius, Math.sin(angle) * radius * 0.83, (index % 3 - 1) * 0.8);
        shard.rotation.set(angle, angle * 0.8, angle * 0.35);
        parent.add(shard);
        pieces.push(shard);
    });

    const coreMaterial = new THREE.MeshStandardMaterial({
        color: 0xddd1ff,
        roughness: 0.16,
        metalness: 0.45,
        emissive: 0x7552d8,
        emissiveIntensity: 0.2,
        transparent: true,
        opacity: 0.65,
        flatShading: true,
    });
    const core = new THREE.Mesh(new THREE.OctahedronGeometry(1.55, 0), coreMaterial);
    parent.add(core);

    const starPositions = new Float32Array(95 * 3);
    for (let index = 0; index < 95; index++) {
        // Deterministic positions avoid visual jumping across navigation.
        const seed = index * 12.9898;
        starPositions[index * 3] = Math.sin(seed) * 5.7;
        starPositions[index * 3 + 1] = Math.cos(index * 7.213) * 3.7;
        starPositions[index * 3 + 2] = -2.5 + Math.sin(index * 4.13) * 1.2;
    }
    const starGeometry = new THREE.BufferGeometry();
    starGeometry.setAttribute('position', new THREE.BufferAttribute(starPositions, 3));
    const starMaterial = new THREE.PointsMaterial({ color: 0xdadfff, size: 0.032, transparent: true, opacity: 0.72 });
    const stars = new THREE.Points(starGeometry, starMaterial);
    scene.add(stars);

    renderer.setClearColor(0x000000, 0);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
    renderer.domElement.className = 'as-universe-canvas';
    renderer.domElement.setAttribute('aria-hidden', 'true');
    host.append(renderer.domElement);

    let frame = null;
    let visible = false;
    let destroyed = false;
    let pointerX = 0;
    let pointerY = 0;
    let elapsed = 0;
    let lastTime = 0;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

    function resize() {
        if (destroyed) return;

        const width = Math.max(1, host.clientWidth);
        const height = Math.max(1, host.clientHeight);
        camera.aspect = width / height;
        camera.position.z = camera.aspect < 0.85 ? 16 : camera.aspect < 1.2 ? 13.5 : 11.5;
        camera.updateProjectionMatrix();
        renderer.setSize(width, height, false);
        renderer.render(scene, camera);
    }

    function draw(time) {
        frame = null;
        if (destroyed || !visible || document.hidden) return;

        const delta = lastTime ? Math.min((time - lastTime) / 1000, 0.05) : 0.016;
        lastTime = time;
        elapsed += delta;

        core.rotation.x = elapsed * 0.15;
        core.rotation.y = elapsed * 0.21;
        pieces.forEach((piece, i) => {
            piece.rotation.y += delta * (0.09 + i * 0.014);
            piece.rotation.z += delta * (i % 2 ? -0.035 : 0.035);
            piece.position.y += Math.cos(elapsed * (0.5 + i * 0.07) + i) * delta * 0.035;
        });
        parent.rotation.x += (pointerY * 0.09 - parent.rotation.x) * 0.027;
        parent.rotation.y += (pointerX * 0.14 - parent.rotation.y) * 0.027;
        stars.rotation.z = Math.sin(elapsed * 0.1) * 0.023;

        renderer.render(scene, camera);
        frame = requestAnimationFrame(draw);
    }

    function updateRunState() {
        if (destroyed) return;
        if (visible && !document.hidden && !reduced.matches) {
            if (frame === null) {
                lastTime = 0;
                frame = requestAnimationFrame(draw);
            }
        } else if (frame !== null) {
            cancelAnimationFrame(frame);
            frame = null;
        }
    }

    const observer = new IntersectionObserver((entries) => {
        visible = entries[0]?.isIntersecting ?? false;
        updateRunState();
    }, { threshold: 0.05 });
    observer.observe(host);

    const resizer = new ResizeObserver(resize);
    resizer.observe(host);

    const pointerTarget = host.parentElement || host;
    const onPointer = (event) => {
        const bounds = pointerTarget.getBoundingClientRect();
        pointerX = ((event.clientX - bounds.left) / Math.max(1, bounds.width) - 0.5) * 2;
        pointerY = ((event.clientY - bounds.top) / Math.max(1, bounds.height) - 0.5) * 2;
    };
    const onLeave = () => { pointerX = 0; pointerY = 0; };
    const onVisibility = () => updateRunState();
    pointerTarget.addEventListener('pointermove', onPointer, { passive: true });
    pointerTarget.addEventListener('pointerleave', onLeave);
    document.addEventListener('visibilitychange', onVisibility);
    reduced.addEventListener('change', onVisibility);
    resize();

    return () => {
        destroyed = true;
        if (frame !== null) cancelAnimationFrame(frame);
        observer.disconnect();
        resizer.disconnect();
        pointerTarget.removeEventListener('pointermove', onPointer);
        pointerTarget.removeEventListener('pointerleave', onLeave);
        document.removeEventListener('visibilitychange', onVisibility);
        reduced.removeEventListener('change', onVisibility);
        geometries.forEach((geometry) => geometry.dispose());
        core.geometry.dispose();
        coreMaterial.dispose();
        pieces.forEach((piece) => piece.material.dispose());
        starGeometry.dispose();
        starMaterial.dispose();
        renderer.dispose();
        renderer.domElement.remove();
    };
}

export function mountUniverse() {
    unmountUniverse();

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (navigator.connection?.saveData) return;
    if (window.matchMedia('(max-width: 680px)').matches) return;
    if (!('IntersectionObserver' in window) || !('ResizeObserver' in window)) return;

    document.querySelectorAll('[data-asah-universe]').forEach((host) => {
        const stop = makeUniverse(host);
        if (stop) activeUniverse.push(stop);
    });
}
