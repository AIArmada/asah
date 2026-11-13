/* ASAH's small interactive ideas: accessible, optional and dependency-free. */

const stories = {
    teach: {
        label: 'YOUR CLASSROOM / REIMAGINED',
        title: "Tomorrow's lesson became a game?",
        description: 'Turn a topic into something learners can play, explore and remember. You bring the knowledge; AI helps you try a new way to share it.',
        image: 'game',
        alt: 'Colourful interactive 3D puzzle representing a playful learning experience',
        action: 'Try an interactive example',
        destination: 'play',
    },
    business: {
        label: 'YOUR BRAND / REIMAGINED',
        title: 'That business idea finally came to life?',
        description: 'Imagine designing a campaign, exploring a product concept and shaping a website without waiting for the perfect moment to begin.',
        image: 'brand',
        alt: 'Vibrant creative concept artwork illustrating campaign possibilities',
        action: 'Explore creative training',
        destination: 'training',
    },
    numbers: {
        label: 'YOUR NUMBERS / REIMAGINED',
        title: 'Your next report told a clearer story?',
        description: 'Take a mountain of information and ask it better questions. Find patterns, make visuals and turn a confusing report into a useful conversation.',
        image: 'data',
        alt: 'Illustrative data and decision-making visual',
        action: 'Explore data training',
        destination: 'training',
    },
    create: {
        label: 'YOUR IMAGINATION / REIMAGINED',
        title: 'Your next idea became a whole world?',
        description: 'Give the story in your head a visual style, a soundtrack and a place to explore. Try new ways to create, even outside your usual craft.',
        image: 'create',
        alt: 'Colourful creative concept artwork',
        action: 'Explore creative training',
        destination: 'training',
    },
    build: {
        label: 'YOUR PROJECT / REIMAGINED',
        title: 'Your prototype was already taking shape?',
        description: 'What if you could turn a rough idea into a working tool, then connect it with agents, APIs and automations that make it genuinely useful?',
        image: 'build',
        alt: 'Three-dimensional form representing an interactive software prototype',
        action: 'Try a playable prototype',
        destination: 'fold',
    },
};

let ideaStudioDelegationReady = false;

// Event delegation survives Livewire's catalogue morphs without duplicate listeners.
export function initialiseIdeaStudios() {
    if (ideaStudioDelegationReady) return;
    ideaStudioDelegationReady = true;

    document.addEventListener('click', (event) => {
        const tab = event.target.closest('[data-asah-idea-choice]');
        if (!tab) return;

        const root = tab.closest('[data-asah-idea-studio]');
        if (!root) return;

        const story = stories[tab.dataset.asahIdeaChoice];
        if (!story) return;

        const result = root.querySelector('[data-asah-idea-result]');
        const title = root.querySelector('[data-asah-idea-title]');
        const description = root.querySelector('[data-asah-idea-description]');
        const image = root.querySelector('[data-asah-idea-image]');
        const label = root.querySelector('[data-asah-idea-label]');
        const action = root.querySelector('[data-asah-idea-link]');
        const actionLabel = action?.querySelector('[data-asah-idea-action-label]');
        const imagePath = root.dataset['asahImg' + story.image[0].toUpperCase() + story.image.slice(1)];
        const destination = root.dataset['asahUrl' + story.destination[0].toUpperCase() + story.destination.slice(1)];
        if (!result || !title || !description || !image || !label || !action || !actionLabel || !imagePath || !destination) return;

        root.querySelectorAll('[data-asah-idea-choice]').forEach((button) => {
            const active = button === tab;
            button.classList.toggle('is-current', active);
            button.setAttribute('aria-pressed', String(active));
        });

        result.dataset.asahMode = tab.dataset.asahIdeaChoice;
        title.textContent = story.title;
        description.textContent = story.description;
        label.textContent = story.label;
        image.src = imagePath;
        image.alt = story.alt;
        action.href = destination;
        actionLabel.textContent = story.action;

        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            result.animate?.([
                { opacity: 0.72, transform: 'translateY(5px)' },
                { opacity: 1, transform: 'translateY(0)' },
            ], { duration: 220, easing: 'ease-out' });
        }
    });
}

let currentSound = null;

export function unmountSoundSketch() {
    if (currentSound) {
        currentSound.close().catch(() => {});
        currentSound = null;
    }
}

export function initialiseSoundSketch() {
    document.querySelectorAll('[data-asah-sound]').forEach((button) => {
        if (button.dataset.asahSoundReady === 'true') return;
        button.dataset.asahSoundReady = 'true';

        button.addEventListener('click', async () => {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;

            if (!AudioContextClass || currentSound) return;

            const status = button.parentElement.querySelector('[data-asah-sound-status]');
            let context;

            try {
                context = new AudioContextClass();
                currentSound = context;
                await context.resume();

                if (currentSound !== context) return;

                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                if (status) status.textContent = 'Playing a little sound sketch…';

                // An original, short browser-generated motif. It is not an AI-generated song.
                const notes = [329.63, 392.0, 493.88, 587.33, 493.88, 659.25];
                const start = context.currentTime + 0.05;

                notes.forEach((frequency, index) => {
                    const oscillator = context.createOscillator();
                    const gain = context.createGain();
                    oscillator.type = index % 2 ? 'sine' : 'triangle';
                    oscillator.frequency.value = frequency;

                    const at = start + index * 0.19;
                    gain.gain.setValueAtTime(0.0001, at);
                    gain.gain.exponentialRampToValueAtTime(0.085, at + 0.025);
                    gain.gain.exponentialRampToValueAtTime(0.0001, at + 0.32);

                    oscillator.connect(gain);
                    gain.connect(context.destination);
                    oscillator.start(at);
                    oscillator.stop(at + 0.34);

                    if (index === notes.length - 1) {
                        oscillator.onended = () => {
                            button.disabled = false;
                            button.removeAttribute('aria-busy');
                            if (status) status.textContent = 'That was a browser-made sketch. Imagine creating your own.';
                            if (currentSound === context) currentSound = null;
                            context.close().catch(() => {});
                        };
                    }
                });
            } catch {
                if (currentSound === context) currentSound = null;
                if (context) context.close().catch(() => {});
                button.disabled = false;
                button.removeAttribute('aria-busy');
                if (status) status.textContent = 'Audio is unavailable here. You can still explore the idea.';
            }
        });
    });
}
