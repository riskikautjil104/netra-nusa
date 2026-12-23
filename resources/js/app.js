import './rich-text-editor';

document.addEventListener('click', (event) => {
    document.querySelectorAll('details[data-nav-dropdown][open]').forEach((dropdown) => {
        if (!dropdown.contains(event.target)) {
            dropdown.removeAttribute('open');
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        document.querySelectorAll('details[data-nav-dropdown][open]').forEach((dropdown) => {
            dropdown.removeAttribute('open');
        });
    }
});

function initScrollReveal() {
    const publicMain = document.getElementById('konten-utama');
    if (publicMain) {
        const autoSelectors = [
            'section > header',
            'article > header',
            'article',
            'figure',
            'form',
            'dl',
            '.divide-y > *',
            '.grid > div',
            '.grid > aside',
        ].join(', ');

        publicMain.querySelectorAll(autoSelectors).forEach((el) => {
            if (el.closest('[data-no-reveal]') || el.hasAttribute('data-no-reveal')) {
                return;
            }
            if (!el.closest('[data-scroll-reveal]') || el.hasAttribute('data-scroll-reveal')) {
                el.classList.add('scroll-reveal');
                el.setAttribute('data-scroll-reveal', '');
            }
        });
    }

    const elements = document.querySelectorAll('[data-scroll-reveal]');
    if (!elements.length) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                } else {
                    entry.target.classList.remove('is-visible');
                }
            });
        },
        {
            threshold: 0.08,
            rootMargin: '0px 0px -24px 0px',
        },
    );

    elements.forEach((el) => observer.observe(el));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initScrollReveal();
        initTeamCarousel();
        initCopyLinks();
    });
} else {
    initScrollReveal();
    initTeamCarousel();
    initCopyLinks();
}

function initCopyLinks() {
    document.querySelectorAll('[data-copy-url]').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.dataset.copyUrl;
            const label = button.querySelector('[data-copy-label]');
            if (!url) {
                return;
            }

            try {
                await navigator.clipboard.writeText(url);
                if (label) {
                    const original = label.textContent;
                    label.textContent = 'Tautan disalin!';
                    window.setTimeout(() => {
                        label.textContent = original;
                    }, 2500);
                }
            } catch {
                window.prompt('Salin tautan berita:', url);
            }
        });
    });
}

function initTeamCarousel() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('[data-team-carousel]').forEach((root) => {
        const track = root.querySelector('[data-team-track]');
        const prevBtn = root.querySelector('[data-team-prev]');
        const nextBtn = root.querySelector('[data-team-next]');
        const pauseBtn = root.querySelector('[data-team-pause]');

        if (!track) {
            return;
        }

        let isPaused = prefersReducedMotion;
        let timerId = null;

        const stepWidth = () => {
            const card = track.querySelector('[data-team-card]');
            return card ? card.getBoundingClientRect().width + 24 : 320;
        };

        const slideNext = () => {
            const maxScroll = track.scrollWidth - track.clientWidth;
            if (maxScroll <= 4) {
                return;
            }
            if (track.scrollLeft >= maxScroll - 8) {
                track.scrollTo({ left: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            } else {
                track.scrollBy({ left: stepWidth(), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            }
        };

        const slidePrev = () => {
            if (track.scrollLeft <= 8) {
                track.scrollTo({ left: track.scrollWidth, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            } else {
                track.scrollBy({ left: -stepWidth(), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            }
        };

        const updatePauseLabel = () => {
            if (!pauseBtn) {
                return;
            }
            pauseBtn.textContent = isPaused ? 'Putar' : 'Jeda';
            pauseBtn.setAttribute('aria-pressed', isPaused ? 'true' : 'false');
        };

        const startTimer = () => {
            if (timerId !== null || isPaused) {
                return;
            }
            timerId = window.setInterval(slideNext, 3500);
        };

        const stopTimer = () => {
            if (timerId !== null) {
                window.clearInterval(timerId);
                timerId = null;
            }
        };

        prevBtn?.addEventListener('click', () => {
            slidePrev();
        });

        nextBtn?.addEventListener('click', () => {
            slideNext();
        });

        pauseBtn?.addEventListener('click', () => {
            isPaused = !isPaused;
            updatePauseLabel();
            if (isPaused) {
                stopTimer();
            } else {
                startTimer();
            }
        });

        root.addEventListener('mouseenter', stopTimer);
        root.addEventListener('mouseleave', startTimer);
        root.addEventListener('focusin', stopTimer);
        root.addEventListener('focusout', startTimer);

        updatePauseLabel();
        startTimer();
    });
}
