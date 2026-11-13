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

export function initialiseIdeaStudios() {
    document.querySelectorAll('[data-asah-idea-studio]').forEach((root) => {
        if (root.dataset.asahIdeaReady === 'true') return;

        root.dataset.asahIdeaReady = 'true';

        const tabs = [...root.querySelectorAll('[data-asah-idea-choice]')];
        const result = root.querySelector('[data-asah-idea-result]');
        const title = root.querySelector('[data-asah-idea-title]');
        const description = root.querySelector('[data-asah-idea-description]');
        const image = root.querySelector('[data-asah-idea-image]');
        const label = root.querySelector('[data-asah-idea-label]');
        const action = root.querySelector('[data-asah-idea-link]');

        if (!result || !title || !description || !image || !label || !action) return;

        const choose = (key) => {
            const story = stories[key];
            if (!story) return;

            tabs.forEach((tab) => {
                const active = tab.dataset.asahIdeaChoice === key;
                tab.classList.toggle('is-current', active);
                tab.setAttribute('aria-pressed', String(active));
            });

            result.dataset.asahMode = key;
            title.textContent = story.title;
            description.textContent = story.description;
            label.textContent = story.label;
            image.src = root.dataset['asahImg' + story.image[0].toUpperCase() + story.image.slice(1)];
            image.alt = story.alt;
            action.href = root.dataset['asahUrl' + story.destination[0].toUpperCase() + story.destination.slice(1)];
            action.querySelector('[data-asah-idea-action-label]').textContent = story.action;
        };

        tabs.forEach((tab) => tab.addEventListener('click', () => choose(tab.dataset.asahIdeaChoice)));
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
