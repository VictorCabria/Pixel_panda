/**
 * Small progressive-enhancement toggles.
 *
 * Usage: <button data-toggle="#target-id" aria-expanded="false" aria-controls="target-id">
 */
function closeAll(except = null) {
    document.querySelectorAll('[data-toggle][aria-expanded="true"]').forEach((button) => {
        if (button !== except) {
            setExpanded(button, false);
        }
    });
}

function setExpanded(button, isExpanded) {
    const target = document.querySelector(button.dataset.toggle);

    button.setAttribute('aria-expanded', String(isExpanded));
    target?.classList.toggle('hidden', !isExpanded);
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-toggle]');

    if (button) {
        const isExpanded = button.getAttribute('aria-expanded') === 'true';
        closeAll(button);
        setExpanded(button, !isExpanded);

        return;
    }

    if (!event.target.closest('[data-toggle-panel]')) {
        closeAll();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeAll();
    }
});

/**
 * Pause button for the background breeze. The choice is remembered across pages;
 * the layout restores it before the first paint.
 */
const breezeToggle = document.querySelector('[data-breeze-toggle]');

function renderBreezeToggle() {
    const isPaused = document.documentElement.hasAttribute('data-breeze-paused');

    breezeToggle.querySelector('[data-breeze-label]').textContent = isPaused ? 'Reanudar animaciones' : 'Pausar animaciones';
}

if (breezeToggle) {
    breezeToggle.hidden = false;
    renderBreezeToggle();

    breezeToggle.addEventListener('click', () => {
        const isPaused = document.documentElement.toggleAttribute('data-breeze-paused');

        try {
            localStorage.setItem('breeze', isPaused ? 'paused' : 'running');
        } catch {
            // Storage can be blocked: the button still works on this page.
        }

        renderBreezeToggle();
    });
}
