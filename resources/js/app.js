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
                    observer.unobserve(entry.target);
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
        initScrollMotion();
        initPublicMediaLoading();
        initGalleryModal();
        initTeamCarousel();
        initCopyLinks();
        initToasts();
        initAdminModal();
    });
} else {
    initScrollReveal();
    initScrollMotion();
    initPublicMediaLoading();
    initGalleryModal();
    initTeamCarousel();
    initCopyLinks();
    initToasts();
    initAdminModal();
}

function initScrollMotion() {
    const progress = document.querySelector('[data-scroll-progress]');
    const backToTop = document.querySelector('[data-back-to-top]');

    if (!progress && !backToTop) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let framePending = false;

    const update = () => {
        const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
        const scrollProgress = scrollableHeight > 0 ? Math.min(window.scrollY / scrollableHeight, 1) : 0;

        if (progress) {
            progress.querySelector('.public-scroll-progress__bar')?.style.setProperty('transform', `scaleX(${scrollProgress})`);
        }

        if (backToTop) {
            const shouldShow = window.scrollY > 520;
            backToTop.hidden = !shouldShow;
            backToTop.setAttribute('aria-hidden', shouldShow ? 'false' : 'true');
        }

        framePending = false;
    };

    const onScroll = () => {
        if (!framePending) {
            framePending = true;
            window.requestAnimationFrame(update);
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });

    update();
}

function initPublicMediaLoading() {
    if (!document.body.classList.contains('public-shell')) {
        return;
    }

    document.querySelectorAll('[data-public-media-frame]').forEach((frame) => {
        const image = frame.querySelector('img');
        if (!image) {
            frame.classList.add('is-loaded');
            return;
        }

        frame.classList.add('is-loading');
        frame.setAttribute('aria-busy', 'true');

        const markLoaded = () => {
            frame.classList.remove('is-loading', 'is-error');
            frame.classList.add('is-loaded');
            frame.setAttribute('aria-busy', 'false');
        };

        const markFailed = () => {
            frame.classList.remove('is-loading', 'is-loaded');
            frame.classList.add('is-error');
            frame.setAttribute('aria-busy', 'false');
        };

        image.addEventListener('load', markLoaded, { once: true });
        image.addEventListener('error', markFailed, { once: true });

        if (image.complete) {
            image.naturalWidth > 0 ? markLoaded() : markFailed();
        }
    });
}

function initGalleryModal() {
    const modal = document.querySelector('[data-gallery-modal]');
    if (!modal) {
        return;
    }

    const image = modal.querySelector('[data-gallery-image]');
    const caption = modal.querySelector('[data-gallery-caption]');
    const credit = modal.querySelector('[data-gallery-credit]');
    const closeButton = modal.querySelector('[data-gallery-close]');
    const backdrop = modal.querySelector('[data-gallery-backdrop]');
    let lastTrigger = null;

    const close = () => {
        modal.hidden = true;
        document.body.classList.remove('gallery-modal-open');
        image?.removeAttribute('src');

        if (lastTrigger) {
            lastTrigger.focus();
        }
    };

    const open = (trigger) => {
        lastTrigger = trigger;
        if (image) {
            image.src = trigger.dataset.gallerySrc || '';
            image.alt = trigger.dataset.galleryAlt || '';
        }

        if (caption) {
            caption.textContent = trigger.dataset.galleryCaption || '';
            caption.hidden = !caption.textContent;
        }

        if (credit) {
            const creditText = trigger.dataset.galleryCredit ? `Kredit foto: ${trigger.dataset.galleryCredit}` : '';
            credit.textContent = creditText;
            credit.hidden = !creditText;
        }

        modal.hidden = false;
        document.body.classList.add('gallery-modal-open');
        closeButton?.focus();
    };

    document.querySelectorAll('[data-gallery-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => open(trigger));
    });

    closeButton?.addEventListener('click', close);
    backdrop?.addEventListener('click', close);
    document.addEventListener('keydown', (event) => {
        if (modal.hidden) {
            return;
        }

        if (event.key === 'Escape') {
            close();
        }
    });
}

function initAdminModal() {
    const modal = document.querySelector('[data-admin-modal]');
    if (!modal) {
        return;
    }

    const closeModal = () => {
        if (modal.dataset.closing === 'true') {
            return;
        }
        modal.dataset.closing = 'true';
        modal.classList.add('modal-closing');
        window.setTimeout(() => modal.remove(), 190);
    };

    modal.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    const backdrop = modal.querySelector('[data-modal-backdrop]');
    backdrop?.addEventListener('click', closeModal);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeModal();
        }
    });
}

function initToasts() {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const dismiss = () => {
            if (toast.dataset.dismissed === 'true') {
                return;
            }
            toast.dataset.dismissed = 'true';
            toast.classList.add('toast-leave');
            window.setTimeout(() => toast.remove(), 220);
        };

        const closeBtn = toast.querySelector('[data-toast-close]');
        closeBtn?.addEventListener('click', dismiss);

        const duration = Number(toast.dataset.toastDuration || 5000);
        if (duration > 0) {
            let timer = window.setTimeout(dismiss, duration);
            toast.addEventListener('mouseenter', () => window.clearTimeout(timer));
            toast.addEventListener('mouseleave', () => {
                timer = window.setTimeout(dismiss, 2500);
            });
        }
    });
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
