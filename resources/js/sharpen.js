import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

const CAPABILITIES = {
    think: {
        label: 'Think',
        icon: 'think',
        color: '#126BEB',
        ink: '#FFFFFF',
    },
    research: {
        label: 'Research',
        icon: 'research',
        color: '#FFD329',
        ink: '#0B1D45',
    },
    create: {
        label: 'Create',
        icon: 'create',
        color: '#FF821C',
        ink: '#0B1D45',
    },
    analyse: {
        label: 'Analyse',
        icon: 'analyse',
        color: '#12B93F',
        ink: '#0B1D45',
    },
    decide: {
        label: 'Decide',
        icon: 'decide',
        color: '#E91428',
        ink: '#FFFFFF',
    },
    apply: {
        label: 'Apply',
        icon: 'apply',
        color: '#FFFFFF',
        ink: '#0B1D45',
    },
};

const SCENARIOS = [
    {
        id: 'friday-proposal',
        kicker: 'Scenario 01 · The proposal',
        title: 'The Friday proposal',
        brief: 'A client needs a proposal by Friday. The team wants to open a tool and start drafting. You want a proposal that wins the work, not just fills the page. Put the six moves in a useful order.',
        steps: [
            { key: 'think', reason: 'Name the decision the client is trying to make. A proposal is a decision aid, not a document.' },
            { key: 'research', reason: 'Understand their context, constraints and what they have already tried. Relevant evidence beats generic capability.' },
            { key: 'analyse', reason: 'Compare two or three possible angles and what each would require. Analysis turns research into a real choice.' },
            { key: 'decide', reason: 'Choose the sharper angle and what to leave out. A proposal that argues for everything argues for nothing.' },
            { key: 'create', reason: 'Draft the proposal around that decision. Creation comes after the thinking, not instead of it.' },
            { key: 'apply', reason: 'Send it with a clear next step and follow up. The work is only useful when it moves.' },
        ],
        hints: [
            'Start with the decision the client needs to make, not the document you need to write.',
            'The second move is to understand what is actually true for the client.',
            'Before you write, choose the angle. Creation is the fifth move here.',
        ],
        takeaway: 'Most weak proposals start at Create. Strong ones start with the decision, earn the evidence, then write.',
    },
    {
        id: 'monthly-report',
        kicker: 'Scenario 02 · The recurring report',
        title: 'The report that keeps rebuilding itself',
        brief: 'Every month, three people rebuild the same report from the same files. It takes two days and still looks different each time. Find the six moves that make it lighter.',
        steps: [
            { key: 'think', reason: 'Define the decision the report is meant to support. If the report does not change a decision, it is decoration.' },
            { key: 'research', reason: 'Map the current steps, files and handoffs. You cannot remove friction you have not seen.' },
            { key: 'create', reason: 'Build the smallest reusable template or workflow. Here, a prototype is the fastest way to learn.' },
            { key: 'analyse', reason: 'Test it on last month\'s data and compare quality and time. Analyse the prototype, not an abstract plan.' },
            { key: 'decide', reason: 'Keep, adjust or abandon the new workflow based on the test, not the enthusiasm of the builder.' },
            { key: 'apply', reason: 'Document it, share it and make it the default. A better workflow in one person\'s head is not a system.' },
        ],
        hints: [
            'What decision is the report supposed to change?',
            'Map the current work before you automate it.',
            'This time, build a small prototype before the deep analysis.',
        ],
        takeaway: 'Sometimes you create to think, then analyse the prototype. The method is a sequence of moves, not a rigid checklist.',
    },
    {
        id: 'difficult-question',
        kicker: 'Scenario 03 · The difficult question',
        title: 'The Friday afternoon question',
        brief: 'A long-standing client sends a difficult question late on Friday. They need a useful reply, not a fast guess. You have an hour. Put the six moves in order.',
        steps: [
            { key: 'think', reason: 'Name the decision the client is actually trying to make. The question is rarely the whole decision.' },
            { key: 'research', reason: 'Find the facts, history and constraints in the account. Do not answer from memory alone.' },
            { key: 'analyse', reason: 'Work out what the facts mean and what is still uncertain. Separate the evidence from the worry.' },
            { key: 'create', reason: 'Draft two possible responses with different trade-offs. Creation helps the decision here.' },
            { key: 'decide', reason: 'Choose the response to send, and what to leave for a conversation. A reply does not need to settle everything.' },
            { key: 'apply', reason: 'Send it with a clear next step and a time to follow up. Close the loop, not just the email.' },
        ],
        hints: [
            'Start with the decision behind the question, not the reply.',
            'Get the facts and history before you interpret them.',
            'Draft the options before you choose. Creation helps the decision here.',
        ],
        takeaway: 'Sometimes you create to decide. The sequence is not a formula; it is a way to keep the work moving in the right direction.',
    },
];

const STORAGE_KEY = 'asah-sharpen-best';
const REDUCED_MOTION = window.matchMedia('(prefers-reduced-motion: reduce)');

const icon = (name, size = 18) => `<svg class="as-icon" width="${size}" height="${size}" aria-hidden="true" focusable="false"><use href="#i-${name}"></use></svg>`;

const formatTime = (milliseconds) => {
    const totalSeconds = Math.max(0, Math.floor(milliseconds / 1000));
    const minutes = Math.floor(totalSeconds / 60);
    const seconds = totalSeconds % 60;

    return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
};

const shuffle = (items) => {
    const copy = [...items];

    for (let index = copy.length - 1; index > 0; index -= 1) {
        const swapIndex = Math.floor(Math.random() * (index + 1));
        [copy[index], copy[swapIndex]] = [copy[swapIndex], copy[index]];
    }

    return copy;
};

const readBest = () => {
    try {
        const value = Number(window.localStorage.getItem(STORAGE_KEY));

        return Number.isFinite(value) && value > 0 ? value : 0;
    } catch {
        return 0;
    }
};

const saveBest = (score) => {
    try {
        window.localStorage.setItem(STORAGE_KEY, String(score));
    } catch {
        // Private browsing can block storage. The game still works.
    }
};

const rankFor = (score) => {
    if (score >= 3000) {
        return { label: 'Master of the Edge', note: 'Fast, precise and clean. The sequence is yours.' };
    }

    if (score >= 2500) {
        return { label: 'Razor Sharp', note: 'Strong judgement under a little pressure.' };
    }

    if (score >= 1900) {
        return { label: 'Clear Edge', note: 'The order is making sense. A little more speed will sharpen it.' };
    }

    if (score >= 1200) {
        return { label: 'Getting Sharp', note: 'You are finding the pattern. Replay a round to make it cleaner.' };
    }

    return { label: 'Still Warming Up', note: 'The reasoning is the win. Try another run and watch the order click.' };
};

const computeScore = (elapsedMs, hintsUsed, mistakes) => {
    const seconds = Math.floor(elapsedMs / 1000);
    const timePenalty = Math.min(600, seconds * 8);
    const hintPenalty = hintsUsed * 75;
    const mistakePenalty = mistakes * 50;
    const speedBonus = seconds <= 45 ? 150 : seconds <= 75 ? 75 : 0;

    return Math.max(100, Math.min(1150, 1000 - timePenalty - hintPenalty - mistakePenalty + speedBonus));
};

const createEdgeScene = (container) => {
    if (!container) {
        return null;
    }

    let renderer;

    try {
        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    } catch {
        return null;
    }

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(36, 1, 0.1, 100);
    camera.position.set(0, 0.15, 11);

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setClearColor(0x000000, 0);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;
    renderer.domElement.setAttribute('aria-hidden', 'true');
    container.classList.add('has-scene');
    container.appendChild(renderer.domElement);

    const artGroup = new THREE.Group();
    scene.add(artGroup);

    const ambient = new THREE.AmbientLight(0xffffff, 0.7);
    scene.add(ambient);

    const hemisphere = new THREE.HemisphereLight(0xbcd7ff, 0x0b1d45, 1.3);
    scene.add(hemisphere);

    const keyLight = new THREE.DirectionalLight(0xffffff, 3.2);
    keyLight.position.set(4, 6, 7);
    scene.add(keyLight);

    const frontLight = new THREE.PointLight(0xffffff, 2.2, 18);
    frontLight.position.set(0, 1.5, 6);
    scene.add(frontLight);

    const coolLight = new THREE.PointLight(0x126beb, 3.4, 14);
    coolLight.position.set(-4, -2, 3);
    scene.add(coolLight);

    const warmLight = new THREE.PointLight(0xffd329, 2.4, 14);
    warmLight.position.set(4, 3, 2);
    scene.add(warmLight);

    const accentLight = new THREE.PointLight(0xffe27a, 1.9, 13);
    accentLight.position.set(3, 2, 3);
    scene.add(accentLight);

    const flashLight = new THREE.PointLight(0xffffff, 0, 9);
    scene.add(flashLight);

    const crystalBase = new THREE.Color(0x17427f);
    const pale = new THREE.Color(0xf6f8ff);
    const baseEmissive = new THREE.Color(0x06132e);
    const redEmissive = new THREE.Color(0xe91428);

    const crystalGeometry = new THREE.IcosahedronGeometry(1.55, 0);
    const crystalMaterial = new THREE.MeshPhysicalMaterial({
        color: crystalBase,
        metalness: 0.2,
        roughness: 0.24,
        clearcoat: 1,
        clearcoatRoughness: 0.12,
        flatShading: true,
        emissive: baseEmissive,
        emissiveIntensity: 0.75,
    });
    const crystal = new THREE.Mesh(crystalGeometry, crystalMaterial);
    crystal.scale.set(1, 1.1, 0.92);
    artGroup.add(crystal);

    const edges = new THREE.LineSegments(
        new THREE.EdgesGeometry(crystalGeometry),
        new THREE.LineBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.13 }),
    );
    crystal.add(edges);

    const core = new THREE.Mesh(
        new THREE.OctahedronGeometry(0.68, 0),
        new THREE.MeshBasicMaterial({
            color: 0xffd329,
            transparent: true,
            opacity: 0.14,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
        }),
    );
    artGroup.add(core);

    const shardGeometry = new THREE.TetrahedronGeometry(0.62, 0);
    const shardEntries = Object.entries(CAPABILITIES).map(([key, capability], index) => {
        const material = new THREE.MeshStandardMaterial({
            color: new THREE.Color(capability.color),
            emissive: new THREE.Color(capability.color),
            emissiveIntensity: 0.06,
            metalness: 0.3,
            roughness: 0.25,
            flatShading: true,
            transparent: true,
            opacity: 0.72,
        });
        const mesh = new THREE.Mesh(shardGeometry, material);
        const angle = (index / Object.keys(CAPABILITIES).length) * Math.PI * 2 - Math.PI / 2;
        const radius = 2.62;

        mesh.position.set(Math.cos(angle) * radius, Math.sin(angle) * radius, 0);
        mesh.rotation.set(0.5, 0.25, angle);
        mesh.scale.set(0.9, 1.5, 0.5);

        artGroup.add(mesh);

        return {
            key,
            mesh,
            material,
            angle,
            radius,
            lit: false,
        };
    });

    const ringMaterial = new THREE.MeshBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.16 });
    const ring = new THREE.Mesh(new THREE.TorusGeometry(2.28, 0.008, 8, 160), ringMaterial);
    ring.rotation.x = Math.PI / 2.5;
    artGroup.add(ring);

    const outerRing = new THREE.Mesh(
        new THREE.TorusGeometry(2.72, 0.005, 8, 160),
        new THREE.MeshBasicMaterial({ color: 0xffd329, transparent: true, opacity: 0.1 }),
    );
    outerRing.rotation.x = Math.PI / 2.5;
    artGroup.add(outerRing);

    const glowTexture = (() => {
        const canvas = document.createElement('canvas');
        canvas.width = 128;
        canvas.height = 128;
        const context = canvas.getContext('2d');
        const gradient = context.createRadialGradient(64, 64, 0, 64, 64, 64);
        gradient.addColorStop(0, 'rgba(255,255,255,1)');
        gradient.addColorStop(0.18, 'rgba(255,255,255,.55)');
        gradient.addColorStop(1, 'rgba(255,255,255,0)');
        context.fillStyle = gradient;
        context.fillRect(0, 0, 128, 128);

        return new THREE.CanvasTexture(canvas);
    })();

    const glow = new THREE.Sprite(
        new THREE.SpriteMaterial({
            map: glowTexture,
            color: 0x9ec4ff,
            transparent: true,
            opacity: 0.34,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
        }),
    );
    glow.scale.set(5.4, 5.4, 1);
    artGroup.add(glow);

    const slashTexture = (() => {
        const canvas = document.createElement('canvas');
        canvas.width = 1024;
        canvas.height = 64;
        const context = canvas.getContext('2d');
        const gradient = context.createLinearGradient(0, 0, 1024, 0);
        gradient.addColorStop(0, 'rgba(255,255,255,0)');
        gradient.addColorStop(0.15, 'rgba(255,255,255,.9)');
        gradient.addColorStop(0.45, 'rgba(255,255,255,1)');
        gradient.addColorStop(0.68, 'rgba(255,211,41,1)');
        gradient.addColorStop(0.86, 'rgba(255,130,28,.9)');
        gradient.addColorStop(1, 'rgba(255,130,28,0)');
        context.fillStyle = gradient;
        context.fillRect(0, 0, 1024, 64);

        return new THREE.CanvasTexture(canvas);
    })();

    const slash = new THREE.Mesh(
        new THREE.PlaneGeometry(8.4, 0.16),
        new THREE.MeshBasicMaterial({
            map: slashTexture,
            transparent: true,
            opacity: 0,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
        }),
    );
    slash.rotation.z = -0.32;
    slash.position.set(-8, 1.1, -1.2);
    artGroup.add(slash);

    const particlePositions = new Float32Array(90 * 3);

    for (let index = 0; index < 90; index += 1) {
        const radius = 2.4 + Math.random() * 3.4;
        const theta = Math.random() * Math.PI * 2;
        const phi = Math.acos(2 * Math.random() - 1);

        particlePositions[index * 3] = radius * Math.sin(phi) * Math.cos(theta);
        particlePositions[index * 3 + 1] = radius * Math.sin(phi) * Math.sin(theta);
        particlePositions[index * 3 + 2] = radius * Math.cos(phi) * 0.6;
    }

    const particleGeometry = new THREE.BufferGeometry();
    particleGeometry.setAttribute('position', new THREE.BufferAttribute(particlePositions, 3));

    const particles = new THREE.Points(
        particleGeometry,
        new THREE.PointsMaterial({
            size: 0.04,
            map: glowTexture,
            color: 0x9ec4ff,
            transparent: true,
            opacity: 0.32,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
            sizeAttenuation: true,
        }),
    );
    artGroup.add(particles);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableZoom = false;
    controls.enablePan = false;
    controls.enableDamping = true;
    controls.dampingFactor = 0.08;
    controls.autoRotate = true;
    controls.autoRotateSpeed = 0.55;
    controls.rotateSpeed = 0.6;

    if (window.matchMedia('(pointer: coarse)').matches) {
        controls.enableRotate = false;
    }

    let animationFrame = 0;
    let celebrating = false;
    let celebrateStart = 0;
    let celebrateSolved = false;
    let wrongPulse = 0;
    let flashStrength = 0;
    let reducedMotion = REDUCED_MOTION.matches;
    const timer = new THREE.Timer();
    const targetPosition = new THREE.Vector3();

    const animate = () => {
        animationFrame = window.requestAnimationFrame(animate);

        timer.update();
        const elapsed = timer.getElapsed();
        const now = window.performance.now();
        const motionTime = reducedMotion ? 0 : elapsed;

        controls.update();

        shardEntries.forEach((shard, index) => {
            const bob = Math.sin(motionTime * 0.65 + index) * 0.055;
            const radius = shard.lit ? 2.16 : shard.radius;
            targetPosition.set(Math.cos(shard.angle) * radius, Math.sin(shard.angle) * radius + bob, 0);

            shard.mesh.position.lerp(targetPosition, 0.09);
            shard.mesh.rotation.z = shard.angle + Math.sin(motionTime * 0.4 + index) * 0.06;
            shard.mesh.scale.lerp(
                new THREE.Vector3(shard.lit ? 1.05 : 0.9, shard.lit ? 1.75 : 1.5, shard.lit ? 0.58 : 0.5),
                0.09,
            );
            shard.material.emissiveIntensity += ((shard.lit ? 2.1 : 0.06) - shard.material.emissiveIntensity) * 0.08;
            shard.material.opacity += ((shard.lit ? 1 : 0.72) - shard.material.opacity) * 0.08;
        });

        crystal.rotation.y = motionTime * 0.13;
        crystal.rotation.x = Math.sin(motionTime * 0.22) * 0.08;
        crystal.scale.x += ((celebrating && celebrateSolved ? 1.08 : 1) - crystal.scale.x) * 0.05;
        crystal.scale.z += ((celebrating && celebrateSolved ? 0.98 : 0.92) - crystal.scale.z) * 0.05;

        core.rotation.y = -motionTime * 0.24;
        core.rotation.x = motionTime * 0.16;
        core.material.opacity = 0.12 + Math.sin(motionTime * 1.1) * 0.03;

        accentLight.position.set(Math.cos(motionTime * 0.55) * 3.4, Math.sin(motionTime * 0.75) * 2.5, 3.1);
        particles.rotation.y = motionTime * 0.035;
        particles.rotation.x = Math.sin(motionTime * 0.06) * 0.06;

        glow.material.opacity = reducedMotion ? 0.3 : 0.3 + Math.sin(motionTime * 0.8) * 0.045;
        ring.rotation.z = motionTime * 0.1;
        outerRing.rotation.z = -motionTime * 0.06;

        if (wrongPulse > 0) {
            wrongPulse = Math.max(0, wrongPulse - 0.035);
            crystalMaterial.emissive.copy(baseEmissive).lerp(redEmissive, wrongPulse);
            crystalMaterial.emissiveIntensity = 0.4 + wrongPulse * 1.8;
        } else if (!celebrating) {
            crystalMaterial.emissive.copy(baseEmissive);
            crystalMaterial.emissiveIntensity = 0.36 + shardEntries.filter((shard) => shard.lit).length * 0.09;
        }

        if (flashStrength > 0) {
            flashStrength = Math.max(0, flashStrength - 0.045);
            flashLight.intensity = flashStrength * 5;
        }

        if (celebrating) {
            const progress = reducedMotion ? 1 : Math.min(1, (now - celebrateStart) / 1600);

            if (celebrateSolved) {
                crystalMaterial.color.copy(crystalBase).lerp(pale, progress);
                crystalMaterial.emissive.copy(baseEmissive).lerp(new THREE.Color(0xffd329), progress * 0.45);
                crystalMaterial.emissiveIntensity = 0.6 + progress * 1.2;
                slash.position.x = -8 + progress * 16;
                slash.material.opacity = Math.sin(progress * Math.PI) * 0.95;
                glow.material.opacity = 0.28 + progress * 0.32;
                glow.scale.setScalar(5.4 + progress * 1.8);
            } else {
                crystalMaterial.color.copy(crystalBase).lerp(new THREE.Color(0x244c88), progress);
                crystalMaterial.emissiveIntensity = 0.45 + progress * 0.35;
                slash.material.opacity = Math.sin(progress * Math.PI) * 0.25;
            }

            if (progress >= 1) {
                celebrating = false;
                slash.material.opacity = 0;
                slash.position.x = -8;
            }
        }

        renderer.render(scene, camera);
    };

    const resize = () => {
        const width = container.clientWidth;
        const height = container.clientHeight;

        if (width === 0 || height === 0) {
            return;
        }

        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    };

    const observer = new ResizeObserver(resize);
    observer.observe(container);
    resize();
    animate();

    return {
        lightStep(key) {
            const shard = shardEntries.find((entry) => entry.key === key);

            if (!shard) {
                return;
            }

            shard.lit = true;
            flashLight.position.copy(shard.mesh.position);
            flashLight.color.set(CAPABILITIES[key].color);
            flashLight.intensity = 4;
            flashStrength = 1;
        },
        pulseWrong() {
            wrongPulse = 1;
        },
        celebrate(solved) {
            celebrating = true;
            celebrateSolved = solved;
            celebrateStart = window.performance.now();
            slash.position.x = -8;
            slash.material.opacity = 0;
            shardEntries.forEach((shard) => {
                shard.lit = true;
            });
        },
        reset() {
            celebrating = false;
            celebrateSolved = false;
            wrongPulse = 0;
            flashStrength = 0;
            flashLight.intensity = 0;
            crystalMaterial.color.copy(crystalBase);
            crystalMaterial.emissive.copy(baseEmissive);
            crystalMaterial.emissiveIntensity = 0.4;
            crystal.scale.set(1, 1.1, 0.92);
            slash.position.x = -8;
            slash.material.opacity = 0;
            glow.scale.set(5.4, 5.4, 1);
            shardEntries.forEach((shard) => {
                shard.lit = false;
                shard.material.opacity = 0.72;
                shard.material.emissiveIntensity = 0.06;
            });
        },
        dispose() {
            window.cancelAnimationFrame(animationFrame);
            observer.disconnect();
            controls.dispose();
            renderer.dispose();
        },
        setReducedMotion(reduced) {
            reducedMotion = reduced;
            controls.autoRotate = !reduced;
        },
    };
};

const initSharpen = () => {
    const root = document.querySelector('[data-sharpen-game]');

    if (!root) {
        return;
    }

    const brief = root.querySelector('[data-game-brief]');
    const play = root.querySelector('[data-game-play]');
    const status = root.querySelector('[data-game-status]');
    const canvasContainer = root.querySelector('[data-game-canvas]');
    const sharpnessLabel = root.querySelector('[data-game-sharpness]');
    const sharpnessMeter = root.querySelector('[data-game-meter]');
    const sharpnessFill = root.querySelector('[data-game-meter-fill]');
    const scene = createEdgeScene(canvasContainer);

    if (scene) {
        scene.setReducedMotion(REDUCED_MOTION.matches);
    }

    const state = {
        screen: 'start',
        roundIndex: 0,
        placed: [],
        trayOrder: [],
        hintsUsed: 0,
        mistakes: 0,
        hintedKey: null,
        startedAt: null,
        elapsed: 0,
        timerId: null,
        roundScore: 0,
        totalScore: 0,
        history: [],
        best: readBest(),
    };

    const scenario = () => SCENARIOS[state.roundIndex];

    const currentStep = () => {
        const current = scenario();

        return current ? current.steps[state.placed.length] : null;
    };

    const setStatus = (message) => {
        if (status) {
            status.innerHTML = message;
        }
    };

    const updateTimerText = () => {
        root.querySelectorAll('[data-timer]').forEach((element) => {
            element.textContent = formatTime(state.elapsed);
        });
    };

    const ensureTimer = () => {
        if (state.startedAt !== null) {
            return;
        }

        state.startedAt = Date.now();
        state.timerId = window.setInterval(() => {
            state.elapsed = Date.now() - state.startedAt;
            updateTimerText();
        }, 250);
    };

    const stopTimer = () => {
        if (state.startedAt !== null) {
            state.elapsed = Date.now() - state.startedAt;
            updateTimerText();
        }

        if (state.timerId !== null) {
            window.clearInterval(state.timerId);
            state.timerId = null;
        }
    };

    const updateSharpness = () => {
        const progress = (state.placed.length / 6) * 100;

        if (sharpnessLabel) {
            sharpnessLabel.textContent = `${state.placed.length} / 6`;
        }

        if (sharpnessMeter) {
            sharpnessMeter.setAttribute('aria-valuenow', String(state.placed.length));
        }

        if (sharpnessFill) {
            sharpnessFill.style.width = `${progress}%`;
        }
    };

    const chipMarkup = (key, capability, extra = '') => `
        <button type="button" class="as-game-chip ${extra}" data-key="${key}" style="--chip-color:${capability.color};--chip-ink:${capability.ink}" aria-label="Choose ${capability.label}">
            <span class="as-game-chip__swatch">${icon(capability.icon, 18)}</span>
            <span>${capability.label}</span>
        </button>
    `;

    const renderHud = () => `
        <div class="as-game-hud">
            <div><span>Round</span><strong data-round-value>${String(state.roundIndex + 1).padStart(2, '0')} / ${String(SCENARIOS.length).padStart(2, '0')}</strong></div>
            <div><span>Time</span><strong data-timer role="timer" aria-live="off">${formatTime(state.elapsed)}</strong></div>
            <div><span>Hints</span><strong data-hint-count>${Math.max(0, 3 - state.hintsUsed)}</strong></div>
            <div><span>Best</span><strong data-best-value>${state.best > 0 ? state.best.toLocaleString() : '—'}</strong></div>
        </div>
    `;

    const renderSequence = () => {
        const current = scenario();

        return current.steps.map((step, index) => {
            const capability = CAPABILITIES[step.key];
            const filled = state.placed[index] === step.key;
            const isNext = !filled && index === state.placed.length;
            const classes = ['as-game-slot', filled ? 'is-filled' : '', isNext ? 'is-next' : ''].filter(Boolean).join(' ');

            if (filled) {
                return `
                    <div class="${classes}" style="--step-color:${capability.color};--step-ink:${capability.ink}">
                        <span class="as-game-slot__num">${String(index + 1).padStart(2, '0')}</span>
                        <span class="as-game-slot__icon">${icon(capability.icon, 16)}</span>
                        <span class="as-game-slot__name">${capability.label}</span>
                    </div>
                `;
            }

            return `
                <div class="${classes}" style="--step-color:${capability.color};--step-ink:${capability.ink}">
                    <span class="as-game-slot__num">${String(index + 1).padStart(2, '0')}</span>
                    <span class="as-game-slot__label">${isNext ? 'Next move' : 'Waiting'}</span>
                </div>
            `;
        }).join('');
    };

    const renderTray = () => state.trayOrder
        .filter((key) => !state.placed.includes(key))
        .map((key) => chipMarkup(key, CAPABILITIES[key], state.hintedKey === key ? 'is-hinted' : ''))
        .join('');

    const renderPlaying = () => {
        const current = scenario();

        brief.innerHTML = `
            ${renderHud()}
            <p class="as-eyebrow as-eyebrow--light">${current.kicker}</p>
            <h2 tabindex="-1" data-round-title>${current.title}</h2>
            <p class="as-game-copy">${current.brief}</p>
        `;

        play.innerHTML = `
            <div class="as-game-sequence">${renderSequence()}</div>
            <div class="as-game-tray">${renderTray()}</div>
            <div class="as-game-controls">
                <button type="button" class="as-btn as-btn--light as-btn--sm" data-hint ${state.hintsUsed >= 3 ? 'disabled' : ''}>
                    ${icon('lightbulb', 16)} Hint <span data-hint-count>${Math.max(0, 3 - state.hintsUsed)}</span>
                </button>
                <button type="button" class="as-btn as-btn--text" data-solution>${icon('route', 16)} Show the solution</button>
                <button type="button" class="as-btn as-btn--text" data-restart>${icon('refresh', 16)} Restart round</button>
            </div>
        `;

        updateSharpness();
    };

    const startRun = () => {
        state.roundIndex = 0;
        state.totalScore = 0;
        state.history = [];
        state.best = readBest();
        renderRound();
    };

    const scrollToGame = () => {
        const target = document.getElementById('game') ?? root;
        const header = document.querySelector('.as-header');
        const offset = (header?.offsetHeight ?? 76) + 4;

        window.scrollTo({
            top: target.getBoundingClientRect().top + window.scrollY - offset,
            behavior: REDUCED_MOTION.matches ? 'auto' : 'smooth',
        });
    };

    const renderRound = () => {
        state.screen = 'playing';
        state.placed = [];
        state.hintsUsed = 0;
        state.mistakes = 0;
        state.hintedKey = null;
        state.startedAt = null;
        state.elapsed = 0;
        state.roundScore = 0;
        state.trayOrder = shuffle(Object.keys(CAPABILITIES));

        stopTimer();
        scene?.reset();
        renderPlaying();
        setStatus('Read the situation. Choose the move that should come next.');
        updateSharpness();

        scrollToGame();
        window.setTimeout(() => {
            brief.querySelector('[data-round-title]')?.focus({ preventScroll: true });
        }, 80);
    };

    const renderResult = (solved) => {
        const current = scenario();
        const totalRounds = SCENARIOS.length;
        const isLast = state.roundIndex === totalRounds - 1;

        brief.innerHTML = `
            <p class="as-eyebrow as-eyebrow--light">Round ${String(state.roundIndex + 1).padStart(2, '0')} ${solved ? 'complete' : 'revealed'}</p>
            <h2 tabindex="-1" data-result-title>${solved ? 'The edge is sharper.' : 'You revealed the sequence.'}</h2>
            <div class="as-game-result__head">
                <p class="as-game-result__score">${state.roundScore.toLocaleString()}<small>Round score</small></p>
                <p class="as-game-result__stats"><strong>${state.totalScore.toLocaleString()}</strong> running total</p>
            </div>
            <div class="as-game-result__stats">
                <span><strong>${formatTime(state.elapsed)}</strong> time</span>
                <span><strong>${state.hintsUsed}</strong> ${state.hintsUsed === 1 ? 'hint' : 'hints'}</span>
                <span><strong>${state.mistakes}</strong> wrong ${state.mistakes === 1 ? 'move' : 'moves'}</span>
            </div>
            <p class="as-game-copy">${solved ? current.takeaway : 'The score is zero for this round, but the reasoning is the point. Replay for a clean run.'}</p>
        `;

        play.innerHTML = `
            <div class="as-game-debrief">
                ${current.steps.map((step) => {
                    const capability = CAPABILITIES[step.key];

                    return `
                        <div class="as-game-debrief__step" style="--step-color:${capability.color};--step-ink:${capability.ink}">
                            <span class="as-game-debrief__icon">${icon(capability.icon, 16)}</span>
                            <div><strong>${capability.label}</strong><p>${step.reason}</p></div>
                        </div>
                    `;
                }).join('')}
            </div>
            <div class="as-game-result__actions">
                <button type="button" class="as-btn as-btn--light" data-next>${isLast ? 'See my final score' : 'Next scenario'} ${icon('arrow-right', 16)}</button>
                <button type="button" class="as-btn as-btn--text" data-restart>${icon('refresh', 16)} Replay this round</button>
            </div>
        `;

        setStatus(solved
            ? 'Round complete. The sequence is explained below.'
            : 'The solution is shown below. That round scores zero, but the reasoning still counts.');
        updateSharpness();

        window.setTimeout(() => {
            brief.querySelector('[data-result-title]')?.focus({ preventScroll: true });
        }, 80);
    };

    const renderFinal = () => {
        state.screen = 'final';
        const previousBest = state.best;
        const best = Math.max(previousBest, state.totalScore);
        const rank = rankFor(state.totalScore);
        const revealed = state.history.some((round) => !round.solved);

        if (best > previousBest) {
            state.best = best;
            saveBest(best);
        }

        brief.innerHTML = `
            <p class="as-eyebrow as-eyebrow--light">Challenge complete</p>
            <h2 tabindex="-1" data-final-title>Your edge is sharper.</h2>
            <p class="as-game-copy">${rank.note}</p>
            <span class="as-game-final__rank">${icon('sparkles', 15)} ${rank.label}</span>
            <p class="as-game-result__score">${state.totalScore.toLocaleString()}<small>Total score</small></p>
            <p class="as-game-final__best">Personal best: <strong>${best.toLocaleString()}</strong>${best > previousBest ? ' · New best' : ''}</p>
            ${revealed ? '<p class="as-game-help">Some rounds were revealed. Replay for a clean run.</p>' : ''}
        `;

        play.innerHTML = `
            <div class="as-game-debrief">
                ${state.history.map((round, index) => `
                    <div class="as-game-debrief__step">
                        <span class="as-game-debrief__icon" style="--step-color:var(--as-white);--step-ink:var(--as-navy)">${String(index + 1).padStart(2, '0')}</span>
                        <div><strong>${SCENARIOS[round.index].title}</strong><p>${formatTime(round.elapsed)} · ${round.hintsUsed} hints · ${round.mistakes} wrong · ${round.score.toLocaleString()} points</p></div>
                    </div>
                `).join('')}
            </div>
            <div class="as-game-result__actions">
                <button type="button" class="as-btn as-btn--light" data-again>${icon('refresh', 16)} Play again</button>
                <button type="button" class="as-btn as-btn--text" data-share>${icon('arrow-up-right', 16)} Copy result</button>
                <a href="/courses" class="as-btn as-btn--outline-light">Explore AI training ${icon('arrow-right', 16)}</a>
            </div>
        `;

        setStatus('Challenge complete. Your best score is stored in this browser.');
        scene?.celebrate(true);

        window.setTimeout(() => {
            brief.querySelector('[data-final-title]')?.focus({ preventScroll: true });
        }, 80);
    };

    const completeRound = (solved) => {
        if (state.screen !== 'playing') {
            return;
        }

        state.screen = 'result';
        stopTimer();
        state.roundScore = solved ? computeScore(state.elapsed, state.hintsUsed, state.mistakes) : 0;
        state.totalScore += state.roundScore;
        state.history.push({
            index: state.roundIndex,
            solved,
            elapsed: state.elapsed,
            hintsUsed: state.hintsUsed,
            mistakes: state.mistakes,
            score: state.roundScore,
        });

        scene?.celebrate(solved);
        renderResult(solved);
    };

    const placeChip = (key) => {
        if (state.screen !== 'playing' || state.placed.includes(key)) {
            return;
        }

        const current = scenario();
        const step = current.steps[state.placed.length];
        const button = play.querySelector(`.as-game-chip[data-key="${key}"]`);

        ensureTimer();

        if (!step || step.key !== key) {
            state.mistakes += 1;
            scene?.pulseWrong();
            button?.classList.add('is-wrong');
            window.setTimeout(() => button?.classList.remove('is-wrong'), 360);
            setStatus('Not quite. Re-read the situation. What does the work need at this point?');
            return;
        }

        state.placed.push(key);
        state.hintedKey = null;
        scene?.lightStep(key);
        renderPlaying();
        updateSharpness();

        if (state.placed.length === 6) {
            completeRound(true);
            return;
        }

        setStatus(`Good. ${CAPABILITIES[key].label} is locked. What should come next?`);
        play.querySelector('.as-game-chip')?.focus({ preventScroll: true });
    };

    const useHint = () => {
        if (state.screen !== 'playing' || state.hintsUsed >= 3) {
            return;
        }

        ensureTimer();
        const current = scenario();
        const hint = current.hints[state.hintsUsed];
        state.hintsUsed += 1;
        state.hintedKey = current.steps[state.placed.length]?.key ?? null;
        setStatus(`<strong>Hint:</strong> ${hint}`);

        root.querySelectorAll('[data-hint-count]').forEach((element) => {
            element.textContent = String(Math.max(0, 3 - state.hintsUsed));
        });

        const hintButton = play.querySelector('[data-hint]');

        if (hintButton) {
            hintButton.disabled = state.hintsUsed >= 3;
        }

        play.querySelectorAll('.as-game-chip').forEach((chip) => {
            chip.classList.toggle('is-hinted', chip.dataset.key === state.hintedKey);
        });
    };

    const showSolution = () => {
        if (state.screen !== 'playing') {
            return;
        }

        ensureTimer();
        const current = scenario();
        state.placed = current.steps.map((step) => step.key);
        renderPlaying();
        updateSharpness();
        completeRound(false);
    };

    const restartRound = () => {
        if (state.screen === 'result') {
            const lastRound = state.history.pop();

            if (lastRound) {
                state.totalScore = Math.max(0, state.totalScore - lastRound.score);
            }
        }

        if (state.screen === 'playing' || state.screen === 'result') {
            renderRound();
        }
    };

    const nextRound = () => {
        if (state.roundIndex >= SCENARIOS.length - 1) {
            renderFinal();
            return;
        }

        state.roundIndex += 1;
        renderRound();
    };

    const shareResult = async () => {
        const rank = rankFor(state.totalScore);
        const text = `I scored ${state.totalScore.toLocaleString()} in the ASAH Sharpening Challenge. ${rank.label}. Six moves, three scenarios, one sharper edge. ${window.location.origin}/sharpen`;

        try {
            await navigator.clipboard.writeText(text);
            setStatus('Result copied to clipboard.');
        } catch {
            setStatus('Could not copy automatically. Select your score above to share it.');
        }
    };

    root.addEventListener('click', (event) => {
        const start = event.target.closest('[data-game-start]');
        const next = event.target.closest('[data-next]');
        const again = event.target.closest('[data-again]');
        const hint = event.target.closest('[data-hint]');
        const solution = event.target.closest('[data-solution]');
        const restart = event.target.closest('[data-restart]');
        const share = event.target.closest('[data-share]');
        const chip = event.target.closest('.as-game-chip');

        if (start) {
            startRun();
            return;
        }

        if (chip) {
            placeChip(chip.dataset.key);
            return;
        }

        if (hint) {
            useHint();
            return;
        }

        if (solution) {
            showSolution();
            return;
        }

        if (restart) {
            restartRound();
            return;
        }

        if (next) {
            nextRound();
            return;
        }

        if (again) {
            startRun();
            return;
        }

        if (share) {
            shareResult();
        }
    });

    if (!window.asahSharpenCtaBound) {
        window.asahSharpenCtaBound = true;
        document.addEventListener('click', (event) => {
            const cta = event.target.closest('[data-game-start-cta]');

            if (!cta) {
                return;
            }

            event.preventDefault();
            scrollToGame();
            startRun();
        });
    }

    const bestLabel = brief.querySelector('[data-game-best]');

    if (bestLabel) {
        bestLabel.textContent = `Personal best: ${state.best > 0 ? state.best.toLocaleString() : 'not set yet'}`;
    }

    updateSharpness();
    setStatus('Your best score stays in this browser. Press start when you are ready.');
    REDUCED_MOTION.addEventListener?.('change', (event) => scene?.setReducedMotion(event.matches));
};

export { initSharpen };
