/* Barber'Q — customer UI behaviour (nav, compare slider, toast, dialogs) */
(function () {
    'use strict';

    /* ------------------------------------------------------------------
       Mobile navigation
       ------------------------------------------------------------------ */
    var nav = document.getElementById('bq-nav');
    var toggle = document.querySelector('[data-bq-nav-toggle]');

    if (nav && toggle) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        });

        nav.querySelectorAll('.bq-nav__links a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* ------------------------------------------------------------------
       Hero logo card — glossy glass tilt
       ------------------------------------------------------------------ */
    var heroStage = document.querySelector('[data-bq-tilt]');
    var heroCard = document.querySelector('[data-bq-tilt-card]');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    var canHover = window.matchMedia('(hover: hover)');

    if (heroStage && heroCard && canHover.matches) {
        var resetGlass = function () {
            heroCard.style.setProperty('--bq-tilt-x', '0deg');
            heroCard.style.setProperty('--bq-tilt-y', '0deg');
            heroCard.style.setProperty('--bq-glow-x', '30%');
            heroCard.style.setProperty('--bq-glow-y', '22%');
            heroCard.style.setProperty('--bq-glint-x', '28%');
        };

        heroStage.addEventListener('pointermove', function (event) {
            if (reduceMotion.matches) {
                return;
            }

            var rect = heroCard.getBoundingClientRect();
            var px = Math.min(1, Math.max(0, (event.clientX - rect.left) / rect.width));
            var py = Math.min(1, Math.max(0, (event.clientY - rect.top) / rect.height));

            heroCard.style.setProperty('--bq-tilt-y', ((px - 0.5) * 5).toFixed(2) + 'deg');
            heroCard.style.setProperty('--bq-tilt-x', ((0.5 - py) * 5).toFixed(2) + 'deg');
            heroCard.style.setProperty('--bq-glow-x', (px * 100).toFixed(2) + '%');
            heroCard.style.setProperty('--bq-glow-y', (py * 100).toFixed(2) + '%');
            heroCard.style.setProperty('--bq-glint-x', (px * 100).toFixed(2) + '%');
        });

        heroStage.addEventListener('pointerleave', resetGlass);
    }

    /* ------------------------------------------------------------------
       Toast
       ------------------------------------------------------------------ */
    var toastEl = document.getElementById('bq-toast');
    var toastTimer = null;

    window.bqToast = function (message) {
        if (!toastEl) {
            return;
        }

        toastEl.textContent = message;
        toastEl.classList.add('is-visible');

        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(function () {
            toastEl.classList.remove('is-visible');
        }, 3200);
    };

    /* ------------------------------------------------------------------
       Before / after compare slider
       ------------------------------------------------------------------ */
    document.querySelectorAll('[data-bq-compare]').forEach(function (frame) {
        var dragging = false;

        function setPosition(clientX) {
            var rect = frame.getBoundingClientRect();
            var pos = ((clientX - rect.left) / rect.width) * 100;
            pos = Math.max(2, Math.min(98, pos));
            frame.style.setProperty('--bq-pos', pos + '%');
        }

        frame.addEventListener('pointerdown', function (event) {
            dragging = true;
            frame.setPointerCapture(event.pointerId);
            setPosition(event.clientX);
        });

        frame.addEventListener('pointermove', function (event) {
            if (dragging) {
                setPosition(event.clientX);
            }
        });

        ['pointerup', 'pointercancel', 'pointerleave'].forEach(function (name) {
            frame.addEventListener(name, function () {
                dragging = false;
            });
        });

        frame.addEventListener('keydown', function (event) {
            var current = parseFloat(frame.style.getPropertyValue('--bq-pos')) || 50;

            if (event.key === 'ArrowLeft') {
                frame.style.setProperty('--bq-pos', Math.max(2, current - 5) + '%');
                event.preventDefault();
            }

            if (event.key === 'ArrowRight') {
                frame.style.setProperty('--bq-pos', Math.min(98, current + 5) + '%');
                event.preventDefault();
            }
        });
    });

    /* ------------------------------------------------------------------
       Dialog helpers: [data-bq-open="#id"] and [data-bq-close]
       ------------------------------------------------------------------ */
    document.querySelectorAll('[data-bq-open]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            var target = document.querySelector(trigger.getAttribute('data-bq-open'));
            if (target && typeof target.showModal === 'function') {
                target.showModal();
            }
        });
    });

    document.querySelectorAll('[data-bq-close]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            var dialog = trigger.closest('dialog');
            if (dialog) {
                dialog.close();
            }
        });
    });

    document.querySelectorAll('dialog.bq-dialog').forEach(function (dialog) {
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) {
                dialog.close();
            }
        });
    });
})();
