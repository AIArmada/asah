/* An honest, illustrative agent workflow: local UI state, no network calls. */
const timers = new Set();

const after = (callback, delay) => {
    const timer = window.setTimeout(() => {
        timers.delete(timer);
        callback();
    }, delay);
    timers.add(timer);
};

export function unmountAgentDemos() {
    timers.forEach((timer) => clearTimeout(timer));
    timers.clear();
}

export function initialiseAgentDemos() {
    document.querySelectorAll('[data-asah-agent-demo]').forEach((root) => {
        if (root.dataset.asahAgentReady === 'true') return;
        root.dataset.asahAgentReady = 'true';

        const button = root.querySelector('[data-asah-agent-start]');
        const steps = [...root.querySelectorAll('[data-asah-agent-step]')];
        const status = root.querySelector('[data-asah-agent-status]');
        if (!button || !status || steps.length !== 3) return;

        button.addEventListener('click', () => {
            if (button.disabled) return;
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');

            steps.forEach((step) => {
                step.classList.remove('is-running', 'is-done');
                step.querySelector('[data-asah-agent-state]').textContent = 'Ready';
            });

            status.textContent = 'Starting the example workflow…';
            const titles = [
                'First, gather the right information.',
                'Next, organise the first draft.',
                'Finally, bring it back for human review.',
            ];
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const interval = reduced ? 190 : 850;

            steps.forEach((step, index) => {
                after(() => {
                    step.classList.add('is-running');
                    step.querySelector('[data-asah-agent-state]').textContent = 'In progress';
                    status.textContent = titles[index];
                }, 180 + index * interval);

                after(() => {
                    step.classList.remove('is-running');
                    step.classList.add('is-done');
                    step.querySelector('[data-asah-agent-state]').textContent = 'Illustrated ✓';

                    if (index === steps.length - 1) {
                        button.disabled = false;
                        button.removeAttribute('aria-busy');
                        button.innerHTML = '<span aria-hidden="true">↻</span> Replay the example';
                        status.textContent = 'Now your judgement takes over. Check, question and improve the result.';
                    }
                }, 180 + index * interval + interval * 0.72);
            });
        });
    });
}
