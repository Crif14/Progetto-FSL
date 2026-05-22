<?php
require_once 'config/db.php';

// ── Validazione parametro GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

//Query con prepared statement─
$sql  = "SELECT fsl.id, fsl.titolo, fsl.descrizione,
                fsl.data_inizio, fsl.data_fine,
                ente.nome AS nome_ente, ente.descrizione AS desc_ente, ente.sito_web
         FROM fsl
         JOIN ente ON fsl.id_ente = ente.id
         WHERE fsl.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);   // "i" = intero
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // FSL non trovato
    header('Location: index.php');
    exit;
}

$fsl = $result->fetch_assoc();

//Calcola durata
$start    = new DateTime($fsl['data_inizio']);
$end      = new DateTime($fsl['data_fine']);
$diff     = $start->diff($end);
$durata   = $diff->m + ($diff->y * 12);

$pageTitle = htmlspecialchars($fsl['titolo']) . ' — FSL Dettaglio';

include 'includes/header.php';
?>

<!--BREADCRUMB-->
<div class="px-6 md:px-12 pt-8 fade-up">
    <nav class="flex items-center gap-2 text-xs font-mono text-muted">
        <a href="index.php" class="hover:text-accent transition-colors">Home</a>
        <span>/</span>
        <span class="text-paper/60">Dettaglio</span>
        <span>/</span>
        <span class="text-accent truncate max-w-xs">
            <?= htmlspecialchars($fsl['titolo']) ?>
        </span>
    </nav>
</div>

<!-- HERO DETTAGLIO-->
<section class="detail-hero px-6 md:px-12 py-16 mt-6 mx-6 md:mx-12 rounded-2xl fade-up fade-up-delay-1">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="inline-block font-mono text-accent text-xs uppercase tracking-widest
                         border border-accent/40 rounded px-2 py-0.5 mb-4">
                <?= htmlspecialchars($fsl['nome_ente']) ?>
            </span>
            <h1 class="font-display text-5xl md:text-7xl text-paper leading-none tracking-wide mb-2">
                <?= htmlspecialchars($fsl['titolo']) ?>
            </h1>
        </div>

        <!-- Meta dati -->
        <div class="flex flex-wrap gap-6 shrink-0">
            <div class="text-right">
                <p class="text-xs font-mono text-muted uppercase tracking-widest mb-1">Inizio</p>
                <p class="font-display text-2xl text-paper">
                    <?= date('M Y', strtotime($fsl['data_inizio'])) ?>
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs font-mono text-muted uppercase tracking-widest mb-1">Fine</p>
                <p class="font-display text-2xl text-paper">
                    <?= date('M Y', strtotime($fsl['data_fine'])) ?>
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs font-mono text-muted uppercase tracking-widest mb-1">Durata</p>
                <p class="font-display text-2xl text-accent">
                    <?= $durata ?> <span class="text-lg">mesi</span>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CORPO PRINCIPALE-->
<main class="px-6 md:px-12 py-12 grid md:grid-cols-3 gap-10 fade-up fade-up-delay-2">

    <!-- Colonna sinistra: Descrizione progetto -->
    <div class="md:col-span-2">
        <p class="text-xs font-mono text-muted uppercase tracking-widest mb-4">
            Descrizione del Progetto
        </p>
        <div class="text-paper/80 leading-relaxed text-lg font-light space-y-4">
            <?php
            // Divide il testo in paragrafi (separati da \n)
            $paragraphs = explode("\n", $fsl['descrizione']);
            foreach ($paragraphs as $p) {
                if (trim($p) !== '') {
                    echo '<p>' . htmlspecialchars(trim($p)) . '</p>';
                }
            }
            ?>
        </div>
    </div>

    <!-- Colonna destra: Info ente -->
    <aside>
        <div class="bg-card border border-white/08 rounded-2xl p-6 sticky top-24">
            <p class="text-xs font-mono text-muted uppercase tracking-widest mb-4">
                Informazioni Ente
            </p>

            <h2 class="font-display text-3xl text-paper mb-3">
                <?= htmlspecialchars($fsl['nome_ente']) ?>
            </h2>

            <p class="text-paper/60 text-sm leading-relaxed mb-6">
                <?= htmlspecialchars($fsl['desc_ente']) ?>
            </p>

            <?php if (!empty($fsl['sito_web'])): ?>
            <a href="<?= htmlspecialchars($fsl['sito_web']) ?>"
               target="_blank" rel="noopener noreferrer"
               class="flex items-center gap-2 text-accent text-sm font-mono
                      hover:underline transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                Visita il sito →
            </a>
            <?php endif; ?>

            <!-- Date compatte -->
            <div class="mt-6 pt-6 border-t border-white/08 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs font-mono text-muted mb-1">Inizio</p>
                    <p class="text-paper text-sm font-semibold">
                        <?= date('d/m/Y', strtotime($fsl['data_inizio'])) ?>
                    </p>
                </div>
                <div>
                    <p class="text-xs font-mono text-muted mb-1">Fine</p>
                    <p class="text-paper text-sm font-semibold">
                        <?= date('d/m/Y', strtotime($fsl['data_fine'])) ?>
                    </p>
                </div>
            </div>
        </div>
    </aside>

</main>

<!-- NAVIGAZIONE TORNA INDIETRO-->
<div class="px-6 md:px-12 pb-12">
    <a href="index.php"
       class="inline-flex items-center gap-2 text-sm font-mono text-muted
              hover:text-accent transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Torna alla Timeline
    </a>
</div>

<?php include 'includes/footer.php'; ?>

<?php
$stmt->close();
$conn->close();
?>
