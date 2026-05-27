<?php
// ============================================================
//  index.php  —  Pagina principale con Timeline
// ============================================================
require_once 'config/db.php';

$pageTitle = 'Portfolio FSL — Home';

// ── Flash message ────────────────────────────────────────────
$flash = '';
if (isset($_GET['success'])) {
    $flash = ($_GET['success'] === 'added')   ? 'FSL aggiunto con successo!'
           : (($_GET['success'] === 'deleted') ? 'FSL eliminato con successo.' : '');
}

// ── Recupera FSL con anno estratto via MySQL YEAR() ──────────
$sql  = "SELECT fsl.id, fsl.titolo, fsl.anno_scolastico, ente.nome AS nome_ente
         FROM fsl
         JOIN ente ON fsl.id_ente = ente.id
         ORDER BY fsl.anno_scolastico ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

// ── Raggruppa per anno scolastico (es. 2023 → "2023/24") ────
$fsl_per_anno = [];
$anni         = [];

while ($row = $result->fetch_assoc()) {
    $anno = $row['anno_scolastico']; // es. "2023/24"
    if (!isset($fsl_per_anno[$anno])) {
        $fsl_per_anno[$anno] = [];
        $anni[] = $anno;
    }
    $fsl_per_anno[$anno][] = $row;
}

$anni = array_unique($anni);
sort($anni);

// ── Enti per il modale ───────────────────────────────────────
$enti_stmt = $conn->prepare("SELECT id, nome FROM ente ORDER BY nome ASC");
$enti_stmt->execute();
$enti = $enti_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$enti_stmt->close();

include 'includes/header.php';
?>

<?php if ($flash): ?>
<div id="flash-message"
     class="fixed top-20 left-1/2 -translate-x-1/2 z-50 px-6 py-3 rounded-full
            bg-accent text-white text-sm font-mono shadow-lg fade-up">
    <?= htmlspecialchars($flash) ?>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════════
     HERO
═══════════════════════════════════════════════════════════ -->
<section class="px-6 md:px-12 pt-16 pb-8 fade-up">
    <p class="font-mono text-accent text-xs tracking-widest uppercase mb-3">Portafoglio</p>
    <h1 class="font-display text-6xl md:text-8xl text-ink leading-none tracking-wide mb-4">
        Formazione<br><span class="text-accent">Scuola</span>Lavoro
    </h1>
    <p class="text-muted text-lg max-w-xl font-light">
        Un percorso cronologico delle mie esperienze in ambito professionale.<br>
        Scorri per esplorare i progetti.
    </p>
</section>

<!-- ═══════════════════════════════════════════════════════════
     PANNELLO GESTIONE
═══════════════════════════════════════════════════════════ -->
<section class="px-6 md:px-12 py-4 fade-up fade-up-delay-1">
    <div class="crud-panel rounded-2xl px-6 py-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-mono text-muted uppercase tracking-widest mb-1">Pannello Gestione</p>
            <p class="text-sm text-muted">Aggiungi o rimuovi esperienze FSL dal database.</p>
        </div>
        <div class="flex gap-3">
            <a href="gestione.php"
               class="flex items-center gap-2 px-5 py-2.5 rounded-full bg-accent text-white
                      text-sm font-semibold hover:bg-accent2 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Gestisci FSL
            </a>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     TIMELINE CON ANNI
═══════════════════════════════════════════════════════════ -->
<section class="relative fade-up fade-up-delay-2">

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

            <?php if (empty($anni)): ?>
            <div class="w-72 text-center text-muted py-12">
                <p class="font-mono text-sm">Nessun FSL trovato.</p>
            </div>

            <?php else: ?>
            <?php foreach ($anni as $anno): ?>
                <?php $card_index = 0; ?>

                <!-- ── MARCATORE ANNO ── -->
                <div class="timeline-year-marker">
                    <div class="year-dot"></div>
                    <span class="year-label"><?= $anno ?></span>
                </div>

                <!-- ── FSL DI QUELL'ANNO ── -->
                <?php foreach ($fsl_per_anno[$anno] as $row): ?>
                <div class="timeline-item">
                    <a href="fsl-dettaglio.php?id=<?= (int)$row['id'] ?>"
                       class="timeline-card mb-20">

                        <span class="card-tag"><?= htmlspecialchars($row['nome_ente']) ?></span>
                        <p class="card-title"><?= htmlspecialchars($row['titolo']) ?></p>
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
                <?php $card_index++; endforeach; ?>

            <?php endforeach; ?>
            <?php endif; ?>

        </div><!-- /timeline-track -->
    </div><!-- /timeline-outer -->
</section>

<p class="text-center text-muted text-xs font-mono py-3 fade-up fade-up-delay-3">
    ← Trascina o scorri per navigare →
</p>

<?php include 'includes/footer.php'; ?>

<script src="js/timeline.js"></script>

<?php
$stmt->close();
$conn->close();
?>