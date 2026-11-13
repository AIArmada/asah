/* Small, dependency-free enhancement for the outcome gallery.
   Everything remains visible and usable if JavaScript is unavailable. */
export function initialiseDiscovery() {
    const root = document.querySelector('[data-asah-discovery]');

    if (!root || root.dataset.discoverReady === 'true') {
        return;
    }

    root.dataset.discoverReady = 'true';

    const group = root.querySelector('[data-asah-filters]');
    const projects = [...root.querySelectorAll('[data-asah-category]')];

    if (!group || projects.length === 0) {
        return;
    }

    const buttons = [...group.querySelectorAll('[data-asah-filter]')];

    const setFilter = (category) => {
        buttons.forEach((button) => {
            const active = button.dataset.asahFilter === category;

            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', String(active));
        });

        projects.forEach((project) => {
            const categories = (project.dataset.asahCategory || '').split(' ');
            const visible = category === 'all' || categories.includes(category);

            project.hidden = !visible;

            // A filtered-in card must remain readable even when previously
            // outside the original intersection-observer viewport.
            if (visible) {
                project.classList.remove('is-reveal-pending');
                project.classList.add('is-visible');
            }
        });
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => setFilter(button.dataset.asahFilter));
    });
}
