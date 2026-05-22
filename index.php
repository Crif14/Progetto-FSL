<?php
require_once 'config/db.php';

$pageTitle = 'FSL — Home';

//Recupera tutti gli FSL con l'ente (JOIN) 
//Prepared statement stile W3Schools
$sql  = "SELECT fsl.id, fsl.titolo, fsl.descrizione, fsl.data_inizio, fsl.data_fine,
                ente.nome AS nome_ente
         FROM fsl
         JOIN ente ON fsl.id_ente = ente.id
         ORDER BY fsl.data_inizio ASC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

//flash message da redirect 
$flash = '';
if (isset($_GET['success'])) {
    $flash = ($_GET['success'] === 'added')   ? 'FSL aggiunto con successo!'
           : (($_GET['success'] === 'deleted') ? 'FSL eliminato con successo.' : '');
}

include 'includes/header.php';
?>

<!--FLASH MESSAGE-->
<?php if ($flash): ?>
<div id="flash-message"
     class="fixed top-20 left-1/2 -translate-x-1/2 z-50 px-6 py-3 rounded-full
            bg-accent text-white text-sm font-mono shadow-lg shadow-accent/30 fade-up">
    <?= htmlspecialchars($flash) ?>
</div>
<?php endif; ?>

<!--HERO / INTRO-->
<section class="px-6 md:px-12 pt-16 pb-8 fade-up">
    <p class="font-mono text-accent text-xs tracking-widest uppercase mb-3">Portafoglio</p>
    <h1 class="font-display text-6xl md:text-8xl text-paper leading-none tracking-wide mb-4">
        Formazione<br><span class="text-accent">Scuola</span>Lavoro
    </h1>
    <p class="text-muted text-lg max-w-xl font-light">
        Un percorso cronologico delle mie esperienze in ambito professionale.<br>
        Scorri per esplorare i progetti.
    </p>
</section>

<!--PANNELLO GESTIONE (Aggiungi / Elimina)-->
<section class="px-6 md:px-12 py-4 fade-up fade-up-delay-1">
    <div class="crud-panel rounded-2xl px-6 py-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-mono text-muted uppercase tracking-widest mb-1">Pannello Gestione</p>
            <p class="text-sm text-paper/60">Aggiungi o rimuovi esperienze FSL dal database.</p>
        </div>
        <div class="flex gap-3">
            <!-- Aggiungi FSL-->
            <button id="btn-aggiungi"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-full bg-accent text-white
                           text-sm font-semibold hover:bg-accent/80 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Aggiungi FSL
            </button>

            <!-- Elimina FSL-->
            <a href="gestione.php"
               class="flex items-center gap-2 px-5 py-2.5 rounded-full border border-white/20 text-paper
                      text-sm font-semibold hover:border-accent/60 hover:bg-white/5 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a1 1 0 01-1-1V5a1 1 0 00-1-1h-4a1 1 0 00-1 1v1a1 1 0 01-1 1H4"/>
                </svg>
                Gestisci FSL
            </a>
        </div>
    </div>
</section>

<!--TIMELINE ORIZZONTALE-->
<section class="relative fade-up fade-up-delay-2">

    <!-- Pulsanti scorrimento-->
    <button id="timeline-prev" class="timeline-nav-btn left-4" aria-label="Scorri a sinistra">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>
    <button id="timeline-next" class="timeline-nav-btn right-4" aria-label="Scorri a destra">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    <div class="timeline-outer">
        <div class="timeline-track">

            <?php if ($result->num_rows === 0): ?>
            <div class="w-72 text-center text-muted py-12">
                <p class="font-mono text-sm">Nessun FSL trovato.</p>
                <p class="text-xs mt-1">Aggiungine uno dal pannello di gestione.</p>
            </div>
            <?php else: ?>

            <?php $index = 0; while ($row = $result->fetch_assoc()): ?>
            <div class="timeline-item">
                <!-- Punto sulla linea -->
                <div class="timeline-dot"></div>

                <!-- Card cliccabile -->
                <a href="fsl-dettaglio.php?id=<?= (int)$row['id'] ?>"
                   class="timeline-card <?= ($index % 2 === 0) ? 'mb-20' : 'mt-20' ?>">

                    <span class="card-tag"><?= htmlspecialchars($row['nome_ente']) ?></span>

                    <p class="card-title"><?= htmlspecialchars($row['titolo']) ?></p>

                    <p class="card-date">
                        <?= date('M Y', strtotime($row['data_inizio'])) ?>
                        &rarr;
                        <?= date('M Y', strtotime($row['data_fine'])) ?>
                    </p>

                    <p class="card-ente">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 opacity-60" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <?= htmlspecialchars($row['nome_ente']) ?>
                    </p>

                    <div class="card-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            </div>
            <?php $index++; endwhile; ?>

            <?php endif; ?>

        </div>
    </div>
</section>

<p class="text-center text-muted text-xs font-mono py-3 fade-up fade-up-delay-3">
    ← Trascina o scorri per navigare →
</p>

<?php include 'includes/footer.php'; ?>

<!-- ─── Scripts ───────────────────────────────────────────── -->
<script src="js/timeline.js"></script>
<script src="js/crud.js"></script>

<!--MODULO AGGIUNGI FSL-->
<div id="modal-aggiungi"
     class="hidden fixed inset-0 z-50 items-center justify-center
            bg-black/70 backdrop-blur-sm p-4">
    <div class="bg-card border border-white/10 rounded-2xl w-full max-w-lg p-8 relative">

        <button id="close-modal-aggiungi"
                class="absolute top-4 right-4 text-muted hover:text-paper transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <h2 class="font-display text-3xl text-paper mb-6 tracking-wide">Aggiungi FSL</h2>

        <form method="POST" action="gestione.php">
            <input type="hidden" name="action" value="add" />

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                        Titolo
                    </label>
                    <input type="text" name="titolo" required
                           placeholder="Es. Sviluppo Web Frontend"
                           class="form-input" />
                </div>

                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                        Descrizione
                    </label>
                    <textarea name="descrizione" required rows="3"
                              placeholder="Descrivi l'attività svolta..."
                              class="form-input resize-none"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                            Data Inizio
                        </label>
                        <input type="date" name="data_inizio" required class="form-input" />
                    </div>
                    <div>
                        <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                            Data Fine
                        </label>
                        <input type="date" name="data_fine" required class="form-input" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                        Ente
                    </label>
                    <?php
                    // Recupera gli enti per la select
                    $enti_stmt = $conn->prepare("SELECT id, nome FROM ente ORDER BY nome ASC");
                    $enti_stmt->execute();
                    $enti_res = $enti_stmt->get_result();
                    ?>
                    <select name="id_ente" required class="form-input">
                        <option value="" disabled selected>— Seleziona ente —</option>
                        <?php while ($ente = $enti_res->fetch_assoc()): ?>
                        <option value="<?= (int)$ente['id'] ?>">
                            <?= htmlspecialchars($ente['nome']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <button type="submit"
                    class="mt-6 w-full py-3 rounded-full bg-accent text-white font-semibold
                           hover:bg-accent/80 transition-colors duration-200 font-mono tracking-wide">
                Salva FSL
            </button>
        </form>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
?>
