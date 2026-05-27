<?php
//  gestione.php  —  CRUD: Aggiungi (INSERT) ed Elimina (DELETE)
require_once 'config/db.php';

$pageTitle = 'Gestione FSL';
$error     = '';

// AGGIUNGI FSL 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $titolo          = trim($_POST['titolo']          ?? '');
    $descrizione     = trim($_POST['descrizione']     ?? '');
    $anno_scolastico = trim($_POST['anno_scolastico'] ?? '');
    $id_ente         = (int)($_POST['id_ente']        ?? 0);

    if ($titolo === '' || $descrizione === '' || $anno_scolastico === '' || $id_ente <= 0) {
        $error = 'Tutti i campi sono obbligatori.';
    } elseif (!preg_match('/^\d{4}\/\d{2}$/', $anno_scolastico)) {
        $error = 'Formato anno scolastico non valido. Usa il formato 2023/24.';
    } else {
        $stmt = $conn->prepare("INSERT INTO fsl (titolo, descrizione, anno_scolastico, id_ente) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $titolo, $descrizione, $anno_scolastico, $id_ente);
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php?success=added');
            exit;
        } else {
            $error = 'Errore durante l\'inserimento: ' . $conn->error;
        }
        $stmt->close();
    }
}

//  ELIMINA FSL 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        $error = 'ID non valido.';
    } else {
        $stmt = $conn->prepare("DELETE FROM fsl WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: gestione.php?success=deleted');
            exit;
        } else {
            $error = 'Errore durante l\'eliminazione: ' . $conn->error;
        }
        $stmt->close();
    }
}

// Dati per la pagina 
$fsl_stmt = $conn->prepare(
    "SELECT fsl.id, fsl.titolo, fsl.anno_scolastico, ente.nome AS nome_ente
     FROM fsl JOIN ente ON fsl.id_ente = ente.id
     ORDER BY fsl.anno_scolastico DESC"
);
$fsl_stmt->execute();
$fsl_result = $fsl_stmt->get_result();

$enti_stmt = $conn->prepare("SELECT id, nome FROM ente ORDER BY nome ASC");
$enti_stmt->execute();
$enti = $enti_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<!-- INTESTAZIONE -->
<section class="px-6 md:px-12 pt-12 pb-6 fade-up">
    <div class="flex items-center gap-4 mb-2">
        <a href="index.php" class="text-muted hover:text-accent transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <p class="text-xs font-mono text-muted uppercase tracking-widest">Pannello Gestione</p>
    </div>
    <h1 class="font-display text-6xl text-ink tracking-wide">
        Gestione <span class="text-accent">FSL</span>
    </h1>
</section>

<?php if ($error): ?>
<div class="mx-6 md:mx-12 mb-6 px-5 py-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm font-mono">
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<?php if (isset($_GET['success'])): ?>
<div id="flash-message"
     class="mx-6 md:mx-12 mb-6 px-5 py-3 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm font-mono">
    FSL eliminato con successo.
</div>
<?php endif; ?>

<div class="px-6 md:px-12 pb-16 grid lg:grid-cols-2 gap-10 fade-up fade-up-delay-1">

    <!-- FORM AGGIUNGI -->
    <div class="crud-panel rounded-2xl p-8">
        <h2 class="font-display text-3xl text-ink mb-6 tracking-wide">Aggiungi FSL</h2>

        <form method="POST" action="gestione.php">
            <input type="hidden" name="action" value="add" />
            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">Titolo *</label>
                    <input type="text" name="titolo" required
                           value="<?= htmlspecialchars($_POST['titolo'] ?? '') ?>"
                           placeholder="Es. Sviluppo Frontend Dashboard"
                           class="form-input" />
                </div>
                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">Descrizione *</label>
                    <textarea name="descrizione" required rows="4"
                              placeholder="Descrivi l'attività svolta..."
                              class="form-input resize-y"><?= htmlspecialchars($_POST['descrizione'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                        Anno Scolastico *
                    </label>
                    <input type="text" name="anno_scolastico" required
                           value="<?= htmlspecialchars($_POST['anno_scolastico'] ?? '') ?>"
                           placeholder="Es. 2025/26"
                           pattern="\d{4}\/\d{2}"
                           class="form-input font-mono" />
                    <p class="text-xs text-muted mt-1">Formato: 2023/24</p>
                </div>
                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">Ente *</label>
                    <select name="id_ente" required class="form-input">
                        <option value="" disabled selected>— Seleziona ente —</option>
                        <?php foreach ($enti as $ente): ?>
                        <option value="<?= (int)$ente['id'] ?>"
                            <?= (isset($_POST['id_ente']) && (int)$_POST['id_ente'] === (int)$ente['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ente['nome']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit"
                    class="mt-6 px-8 py-3 rounded-full bg-accent text-white font-semibold
                           hover:bg-accent2 transition-colors duration-200 font-mono tracking-wide">
                + Salva FSL
            </button>
        </form>
    </div>

    <!-- LISTA FSL CON ELIMINA -->
    <div>
        <h2 class="font-display text-3xl text-ink tracking-wide mb-6">FSL Registrati</h2>

        <?php if ($fsl_result->num_rows === 0): ?>
        <p class="text-muted font-mono text-sm">Nessun FSL registrato.</p>
        <?php else: ?>

        <div class="rounded-2xl border border-border overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-bg border-b border-border">
                        <th class="text-left px-5 py-3 font-mono text-xs text-muted uppercase tracking-widest">Titolo</th>
                        <th class="text-left px-5 py-3 font-mono text-xs text-muted uppercase tracking-widest">Anno</th>
                        <th class="text-left px-5 py-3 font-mono text-xs text-muted uppercase tracking-widest">Ente</th>
                        <th class="text-right px-5 py-3 font-mono text-xs text-muted uppercase tracking-widest">Azione</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $fsl_result->fetch_assoc()): ?>
                    <tr class="border-b border-border last:border-0 hover:bg-bg transition-colors">
                        <td class="px-5 py-3 text-ink font-medium">
                            <a href="fsl-dettaglio.php?id=<?= (int)$row['id'] ?>"
                               class="hover:text-accent transition-colors">
                                <?= htmlspecialchars($row['titolo']) ?>
                            </a>
                        </td>
                        <td class="px-5 py-3 font-mono text-xs text-accent font-semibold">
                            <?= htmlspecialchars($row['anno_scolastico']) ?>
                        </td>
                        <td class="px-5 py-3 text-muted text-xs"><?= htmlspecialchars($row['nome_ente']) ?></td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="gestione.php"
                                  class="form-delete inline-block"
                                  data-titolo="<?= htmlspecialchars($row['titolo']) ?>">
                                <input type="hidden" name="action" value="delete" />
                                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>" />
                                <button type="submit"
                                        class="px-3 py-1 rounded-full border border-red-300 text-red-500
                                               text-xs font-mono hover:bg-red-50 transition-colors">
                                    Elimina
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
<script src="js/crud.js"></script>

<?php
$fsl_stmt->close();
$enti_stmt->close();
$conn->close();
?>