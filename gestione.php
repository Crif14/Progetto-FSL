<?php
// ============================================================
//  gestione.php  —  CRUD: Inserimento (INSERT) e Eliminazione (DELETE)
//  Stile W3Schools con prepared statements MySQLi OO
// ============================================================
require_once 'config/db.php';

$pageTitle = 'Gestione FSL';
$error     = '';
$success   = '';


//AGGIUNGI FSL (INSERT INTO con Prepared Statement)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {

    // Sanifica input
    $titolo      = trim($_POST['titolo']      ?? '');
    $descrizione = trim($_POST['descrizione'] ?? '');
    $data_inizio = trim($_POST['data_inizio'] ?? '');
    $data_fine   = trim($_POST['data_fine']   ?? '');
    $id_ente     = (int)($_POST['id_ente']    ?? 0);

    if ($titolo === '' || $descrizione === '' || $data_inizio === '' || $data_fine === '' || $id_ente <= 0) {
        $error = 'Tutti i campi sono obbligatori.';
    } elseif ($data_fine < $data_inizio) {
        $error = 'La data di fine non può precedere la data di inizio.';
    } else {
        // Prepared Statement INSERT — stile W3Schools
        $sql  = "INSERT INTO fsl (titolo, descrizione, data_inizio, data_fine, id_ente)
                 VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        // Bind: s=string, i=integer
        $stmt->bind_param("ssssi", $titolo, $descrizione, $data_inizio, $data_fine, $id_ente);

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

//ELIMINA FSL (DELETE FROM con Prepared Statement)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {

    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        $error = 'ID non valido.';
    } else {
        //Prepared Statement DELETE — stile W3Schools
        $sql  = "DELETE FROM fsl WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);   // "i" = intero

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php?success=deleted');
            exit;
        } else {
            $error = 'Errore durante l\'eliminazione: ' . $conn->error;
        }
        $stmt->close();
    }
}

//Recupera lista FSL per la tabella
$sql    = "SELECT fsl.id, fsl.titolo, fsl.data_inizio, fsl.data_fine, ente.nome AS nome_ente
           FROM fsl
           JOIN ente ON fsl.id_ente = ente.id
           ORDER BY fsl.data_inizio DESC";
$stmt   = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

//Recupera enti per la form
$enti_stmt = $conn->prepare("SELECT id, nome FROM ente ORDER BY nome ASC");
$enti_stmt->execute();
$enti_res = $enti_stmt->get_result();
$enti = $enti_res->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<!--INTESTAZIONE PAGINA-->
<section class="px-6 md:px-12 pt-12 pb-6 fade-up">
    <div class="flex items-center gap-4 mb-2">
        <a href="index.php"
           class="text-muted hover:text-accent transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <p class="text-xs font-mono text-muted uppercase tracking-widest">Pannello Gestione</p>
    </div>
    <h1 class="font-display text-6xl text-paper tracking-wide">Gestione <span class="text-accent">FSL</span></h1>
</section>

<!-- Flash errore/successo -->
<?php if ($error): ?>
<div class="mx-6 md:mx-12 mb-6 px-5 py-3 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm font-mono">
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<!--FORM AGGIUNGI FSL-->
<section class="px-6 md:px-12 pb-12 fade-up fade-up-delay-1">
    <div class="crud-panel rounded-2xl p-8 max-w-2xl mb-12">
        <h2 class="font-display text-3xl text-paper mb-6 tracking-wide">
            Aggiungi Nuovo FSL
        </h2>

        <form method="POST" action="gestione.php">
            <input type="hidden" name="action" value="add" />

            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                        Titolo *
                    </label>
                    <input type="text" name="titolo" required
                           value="<?= htmlspecialchars($_POST['titolo'] ?? '') ?>"
                           placeholder="Es. Sviluppo Frontend Dashboard"
                           class="form-input" />
                </div>

                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                        Descrizione *
                    </label>
                    <textarea name="descrizione" required rows="4"
                              placeholder="Descrivi dettagliatamente l'attività svolta..."
                              class="form-input resize-y"><?= htmlspecialchars($_POST['descrizione'] ?? '') ?></textarea>
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                            Data Inizio *
                        </label>
                        <input type="date" name="data_inizio" required
                               value="<?= htmlspecialchars($_POST['data_inizio'] ?? '') ?>"
                               class="form-input" />
                    </div>
                    <div>
                        <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                            Data Fine *
                        </label>
                        <input type="date" name="data_fine" required
                               value="<?= htmlspecialchars($_POST['data_fine'] ?? '') ?>"
                               class="form-input" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono text-muted uppercase tracking-widest mb-1.5">
                             <?= (isset($_POST['id_ente']) && (int)$_POST['id_ente'] === (int)$ente['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ente['nome']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit"
                    class="mt-6 px-8 py-3 rounded-full bg-accent text-white font-semibold
                           hover:bg-accent/80 transition-colors duration-200 font-mono tracking-wide">
                + Salva FSL
            </button>
        </form>
    </div>         Ente *
                    </label>
                    <select name="id_ente" required class="form-input">
                        <option value="" disabled selected>— Seleziona ente —</option>
                        <?php foreach ($enti as $ente): ?>
                        <option value="<?= (int)$ente['id'] ?>"
              

    <!-- LISTA FSL CON PULSANTI ELIMINA-->
    <h2 class="font-display text-4xl text-paper tracking-wide mb-6">
        FSL Registrati
    </h2>

    <?php if ($result->num_rows === 0): ?>
    <div class="text-muted font-mono text-sm py-8">
        Nessun FSL registrato nel database.
    </div>
    <?php else: ?>

    <div class="overflow-x-auto rounded-2xl border border-white/08">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-white/08 bg-white/03">
                    <th class="text-left px-6 py-4 font-mono text-xs text-muted uppercase tracking-widest">ID</th>
                    <th class="text-left px-6 py-4 font-mono text-xs text-muted uppercase tracking-widest">Titolo</th>
                    <th class="text-left px-6 py-4 font-mono text-xs text-muted uppercase tracking-widest">Ente</th>
                    <th class="text-left px-6 py-4 font-mono text-xs text-muted uppercase tracking-widest">Periodo</th>
                    <th class="text-right px-6 py-4 font-mono text-xs text-muted uppercase tracking-widest">Azioni</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr class="border-b border-white/05 hover:bg-white/03 transition-colors">
                    <td class="px-6 py-4 font-mono text-muted text-xs">#<?= (int)$row['id'] ?></td>
                    <td class="px-6 py-4 text-paper font-medium">
                        <a href="fsl-dettaglio.php?id=<?= (int)$row['id'] ?>"
                           class="hover:text-accent transition-colors">
                            <?= htmlspecialchars($row['titolo']) ?>
                        </a>
                    </td>
                    <td class="px-6 py-4 text-muted"><?= htmlspecialchars($row['nome_ente']) ?></td>
                    <td class="px-6 py-4 font-mono text-xs text-muted">
                        <?= date('d/m/Y', strtotime($row['data_inizio'])) ?>
                        →
                        <?= date('d/m/Y', strtotime($row['data_fine'])) ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <!-- Form DELETE — prepared statement in gestione.php -->
                        <form method="POST" action="gestione.php"
                              class="form-delete inline-block"
                              data-titolo="<?= htmlspecialchars($row['titolo']) ?>">
                            <input type="hidden" name="action" value="delete" />
                            <input type="hidden" name="id"     value="<?= (int)$row['id'] ?>" />
                            <button type="submit"
                                    class="px-4 py-1.5 rounded-full border border-red-500/40 text-red-400
                                           text-xs font-mono hover:bg-red-500/10 transition-colors">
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
</section>

<?php include 'includes/footer.php'; ?>

<script src="js/crud.js"></script>

<?php
$stmt->close();
$enti_stmt->close();
$conn->close();
?>
