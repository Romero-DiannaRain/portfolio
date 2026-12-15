const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const role = document.querySelector('[data-role]');
const roles = ['Web developer / Manila, PH', 'Responsive web applications', 'Laravel & Tailwind CSS'];
let roleTimer;

function startRoleAnimation() {
    window.clearTimeout(roleTimer);

    if (!role) {
        return;
    }

    role.textContent = roles[0];

    if (reducedMotion.matches) {
        return;
    }

    let roleIndex = 0;
    let length = roles[0].length;
    let deleting = true;

    function typeRole() {
        const phrase = roles[roleIndex];
        length += deleting ? -1 : 1;
        role.textContent = phrase.slice(0, length);

        let delay = deleting ? 32 : 62;
        if (deleting && length === 0) {
            roleIndex = (roleIndex + 1) % roles.length;
            deleting = false;
            delay = 220;
        } else if (!deleting && length === phrase.length) {
            deleting = true;
            delay = 2200;
        }

        roleTimer = window.setTimeout(typeRole, delay);
    }

    roleTimer = window.setTimeout(typeRole, 2500);
}

startRoleAnimation();
reducedMotion.addEventListener('change', startRoleAnimation);

if (!reducedMotion.matches && 'IntersectionObserver' in window) {
    const hiddenClasses = ['opacity-0', 'translate-y-4'];
    const observer = new IntersectionObserver((entries) => {
        for (const { isIntersecting, target } of entries) {
            if (!isIntersecting) {
                continue;
            }

            target.classList.remove(...hiddenClasses);
            observer.unobserve(target);

            if (!reducedMotion.matches) {
                target.querySelectorAll('[data-terminal-line]').forEach((line, index) => {
                    line.animate(
                        [{ clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0)' }],
                        { duration: 450, delay: 250 * index, easing: 'steps(20)', fill: 'backwards' },
                    );
                });
            }
        }
    }, { threshold: 0.12 });

    for (const element of document.querySelectorAll('[data-reveal]')) {
        element.classList.add(...hiddenClasses, 'motion-safe:transition', 'duration-700', 'ease-out');
        observer.observe(element);
    }
}

window.addEventListener('pointermove', (event) => {
    if (!reducedMotion.matches && event.pointerType === 'mouse') {
        document.documentElement.style.setProperty('--pointer-x', event.clientX + 'px');
        document.documentElement.style.setProperty('--pointer-y', event.clientY + 'px');
    }
}, { passive: true });

const ticker = document.querySelector('[data-ticker]');
const tickerToggle = ticker?.querySelector('[data-ticker-toggle]');
const tickerTrack = ticker?.querySelector('.technology-track');

if (tickerToggle && tickerTrack) {
    ticker.hidden = false;
    tickerToggle.addEventListener('click', () => {
        const paused = tickerTrack.classList.toggle('is-paused');
        tickerToggle.textContent = paused ? 'Play' : 'Pause';
        tickerToggle.setAttribute('aria-label', paused ? 'Play technology ticker' : 'Pause technology ticker');
    });
}

const composeDialog = document.getElementById('contact-compose');
const openCompose = document.querySelector('[data-open-compose]');

if (composeDialog && openCompose) {
    openCompose.addEventListener('click', () => composeDialog.showModal());
    composeDialog.querySelector('[data-close-compose]').addEventListener('click', () => composeDialog.close());
    composeDialog.addEventListener('close', () => openCompose.focus());

}

const contactForm = composeDialog?.querySelector('form');
const contactFeedback = composeDialog?.querySelector('[data-contact-feedback]');

if (contactForm && contactFeedback) {
    const submitButton = contactForm.querySelector('button[type="submit"]');

    function showFeedback(state, message) {
        contactFeedback.dataset.state = state;
        contactFeedback.textContent = message;
        contactFeedback.hidden = false;
    }

    contactForm.addEventListener('invalid', (event) => {
        const firstInvalid = contactForm.querySelector(':invalid');
        if (event.target === firstInvalid) {
            const label = firstInvalid.labels?.[0]?.textContent.trim();
            showFeedback('error', `${label ? `${label}: ` : ''}${firstInvalid.validationMessage}`);
        }
    }, true);

    contactForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        submitButton.disabled = true;
        submitButton.textContent = 'Sending…';
        showFeedback('pending', 'Sending your message…');

        const controller = new AbortController();
        const timeout = window.setTimeout(() => controller.abort(), 35_000);

        try {
            const response = await fetch(contactForm.action, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(Object.fromEntries(new FormData(contactForm))),
                signal: controller.signal,
            });
            const data = await response.json();

            if (!response.ok) {
                showFeedback('error', data.message || 'Your message could not be sent. Please try again later.');
                return;
            }

            contactForm.reset();
            showFeedback('success', data.message);
        } catch {
            showFeedback('error', 'Could not confirm delivery. Please try again later.');
        } finally {
            window.clearTimeout(timeout);
            submitButton.disabled = false;
            submitButton.textContent = 'Send message';
        }
    });
}

const copyButton = document.querySelector('[data-copy-email]');
const copyFeedback = document.querySelector('[data-copy-feedback]');

if (copyButton && copyFeedback && navigator.clipboard?.writeText) {
    copyButton.hidden = false;
    copyButton.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(copyButton.dataset.copyEmail);
            copyFeedback.textContent = 'Email address copied.';
        } catch {
            copyFeedback.textContent = 'Could not copy the address.';
        }
    });
}
