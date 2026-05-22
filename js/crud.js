/* ============================================================
   js/crud.js  —  Interattività UI per le operazioni CRUD
============================================================ */

document.addEventListener('DOMContentLoaded', () => {

    /* ── Toggle modale Aggiungi FSL ────────────────────────── */
    const btnAdd    = document.getElementById('btn-aggiungi');
    const modalAdd  = document.getElementById('modal-aggiungi');
    const btnCloseAdd = document.getElementById('close-modal-aggiungi');

    if (btnAdd && modalAdd) {
        btnAdd.addEventListener('click', () => {
            modalAdd.classList.remove('hidden');
            modalAdd.classList.add('flex');
        });
    }

    if (btnCloseAdd && modalAdd) {
        btnCloseAdd.addEventListener('click', () => {
            modalAdd.classList.add('hidden');
            modalAdd.classList.remove('flex');
        });
    }

    // Chiudi cliccando fuori dalla modale
    if (modalAdd) {
        modalAdd.addEventListener('click', (e) => {
            if (e.target === modalAdd) {
                modalAdd.classList.add('hidden');
                modalAdd.classList.remove('flex');
            }
        });
    }

    /* ── Conferma eliminazione ─────────────────────────────── */
    const deleteForms = document.querySelectorAll('.form-delete');

    deleteForms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            const titolo = form.dataset.titolo || 'questo elemento';
            const confirmed = window.confirm(
                `Sei sicuro di voler eliminare "${titolo}"?\nQuesta operazione è irreversibile.`
            );
            if (!confirmed) e.preventDefault();
        });
    });

    /* ── Flash message auto-dismiss ───────────────────────── */
    const flash = document.getElementById('flash-message');
    if (flash) {
        setTimeout(() => {
            flash.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            flash.style.opacity    = '0';
            flash.style.transform  = 'translateY(-10px)';
            setTimeout(() => flash.remove(), 500);
        }, 3500);
    }

    /* ── Escape per chiudere la modale ─────────────────────── */
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modalAdd) {
            modalAdd.classList.add('hidden');
            modalAdd.classList.remove('flex');
        }
    });

});
