/* ============================================================
   js/timeline.js  —  Scorrimento drag della timeline orizzontale
============================================================ */

document.addEventListener('DOMContentLoaded', () => {

    const outer = document.querySelector('.timeline-outer');
    const track = document.querySelector('.timeline-track');

    if (!outer || !track) return;

    /* ── Stato drag ────────────────────────────────────────── */
    let isDragging  = false;
    let startX      = 0;
    let currentX    = 0;
    let targetX     = 0;
    const FRICTION  = 0.08;    // inerzia (0 = istantaneo, 1 = non si muove mai)
    let rafId       = null;

    /* ── Limiti scorrimento ────────────────────────────────── */
    const getMaxScroll = () => {
        return -(track.scrollWidth - outer.clientWidth);
    };

    const clamp = (val, min, max) => Math.min(Math.max(val, min), max);

    /* ── Animazione lerp ───────────────────────────────────── */
    const animate = () => {
        currentX += (targetX - currentX) * (1 - FRICTION);

        // Snap al limite se molto vicino
        if (Math.abs(targetX - currentX) < 0.5) currentX = targetX;

        track.style.transform = `translateX(${currentX}px)`;
        rafId = requestAnimationFrame(animate);
    };
    rafId = requestAnimationFrame(animate);

    /* ── Mouse drag ────────────────────────────────────────── */
    outer.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.clientX - currentX;
        outer.style.cursor = 'grabbing';
    });

    window.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        const raw = e.clientX - startX;
        targetX = clamp(raw, getMaxScroll(), 0);
    });

    window.addEventListener('mouseup', () => {
        isDragging = false;
        outer.style.cursor = 'grab';
    });

    /* ── Scroll con rotella ────────────────────────────────── */
    outer.addEventListener('wheel', (e) => {
        e.preventDefault();
        const delta = e.deltaY || e.deltaX;
        targetX = clamp(targetX - delta * 1.2, getMaxScroll(), 0);
    }, { passive: false });

    /* ── Touch (mobile) ────────────────────────────────────── */
    let touchStartX = 0;

    outer.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX - currentX;
    }, { passive: true });

    outer.addEventListener('touchmove', (e) => {
        const raw = e.touches[0].clientX - touchStartX;
        targetX = clamp(raw, getMaxScroll(), 0);
    }, { passive: true });

    /* ── Pulsanti freccia ──────────────────────────────────── */
    const STEP = 340;

    const btnLeft  = document.getElementById('timeline-prev');
    const btnRight = document.getElementById('timeline-next');

    if (btnLeft) {
        btnLeft.addEventListener('click', () => {
            targetX = clamp(targetX + STEP, getMaxScroll(), 0);
        });
    }

    if (btnRight) {
        btnRight.addEventListener('click', () => {
            targetX = clamp(targetX - STEP, getMaxScroll(), 0);
        });
    }

    /* ── Evita che il click dopo drag apra il link ─────────── */
    let dragDelta = 0;
    let lastDownX = 0;

    outer.addEventListener('mousedown', (e) => { lastDownX = e.clientX; });

    outer.addEventListener('click', (e) => {
        dragDelta = Math.abs(e.clientX - lastDownX);
        if (dragDelta > 8) e.preventDefault();
    }, true);

});
