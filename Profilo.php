<?php
require_once 'config/db.php';
$pageTitle = 'Chi Sono — Portfolio FSL';

/ Recupera certificazioni dal DB divise per categoria
$sql  = "SELECT * FROM certificazione ORDER BY categoria, anno DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$cert_result = $stmt->get_result();

$cert_linguistiche = [];
$cert_informatiche = [];

while ($c = $cert_result->fetch_assoc()) {
    if ($c['categoria'] === 'linguistica') {
        $cert_linguistiche[] = $c;
    } else {
        $cert_informatiche[] = $c;
    }
}
$stmt->close();
$conn->close();

include 'includes/header.php';
?>

<!--  HERO PERSONALE-->
<section class="px-6 md:px-12 pt-16 pb-12 fade-up">
    <div class="flex flex-col md:flex-row items-start md:items-center gap-10">

        <!-- Foto profilo grande -->
        <div class="relative shrink-0">
            <div class="w-32 h-32 md:w-44 md:h-44 rounded-2xl overflow-hidden
                        ring-4 ring-accent/30 bg-muted flex items-center justify-center">
                <img src="assets/profilo.jpg"
                     alt="Foto profilo"
                     class="w-full h-full object-cover"
                     onerror="this.style.display='none';this.parentElement.innerHTML='<span class=\'font-display text-6xl text-paper\'>CS</span>'" />
            </div>
        </div>

        <!-- Titolo e sottotitolo -->
        <div>
            <p class="text-xs font-mono text-accent uppercase tracking-widest mb-2">Profilo</p>
            <h1 class="font-display text-5xl md:text-7xl text-paper leading-none tracking-wide mb-3">
                Cristian<br><span class="text-accent">Squeo</span>
            </h1>
            <p class="text-muted text-xl font-light max-w-lg">
                Studente di Informatica · I.T.T. Panetti-Pitagora, Bari
            </p>
        </div>
    </div>
</section>

<!-- CORPO: DESCRIZIONE + PUNTI DI FORZA-->
<main class="px-6 md:px-12 pb-16 grid md:grid-cols-5 gap-12 fade-up fade-up-delay-1">

    <!-- Colonna sinistra: Chi sono + Stack -->
    <div class="md:col-span-3">
        <p class="text-xs font-mono text-muted uppercase tracking-widest mb-5">Su di Me</p>

        <div class="space-y-5 text-paper/75 text-lg font-light leading-relaxed">
            <p>
                Sono <span class="text-paper font-medium">Cristian Squeo</span>, studente di Tecnico Informatica
                all'I.T.T. Panetti-Pitagora di Bari. Attraverso i percorsi PCTO ho avuto la possibilità
                di collaborare con realtà come <span class="text-paper font-medium">Accenture, IBM e Auriga</span>,
                acquisendo esperienza concreta nel mondo professionale dell'IT.
            </p>
            <p>
                Mi appassionano lo sviluppo web full-stack, l'intelligenza artificiale e la cybersecurity.
                Ho partecipato al <span class="text-paper font-medium">GDG Fest di Bari</span> presentando
                una ricerca sui bias nei modelli generativi, un'esperienza che mi ha insegnato a comunicare
                temi tecnici complessi a un pubblico eterogeneo.
            </p>
            <p>
                Sono curioso, orientato ai risultati e convinto che la tecnologia debba essere
                accessibile e responsabile.
            </p>
        </div>

        <!-- Stack tecnologico -->
        <div class="mt-10">
            <p class="text-xs font-mono text-muted uppercase tracking-widest mb-4">Tech Stack</p>
            <div class="flex flex-wrap gap-2">
                <?php
                $stack = ['PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript', 'Tailwind CSS',
                          'Python', 'Git', 'Linux', 'Cisco Networking', 'REST API'];
                foreach ($stack as $tech):
                ?>
                <span class="px-3 py-1 rounded-full border border-white/15 text-paper/70
                             text-xs font-mono hover:border-accent/50 hover:text-accent
                             transition-colors cursor-default">
                    <?= htmlspecialchars($tech) ?>
                </span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Colonna destra: Punti di forza -->
    <aside class="md:col-span-2">
        <p class="text-xs font-mono text-muted uppercase tracking-widest mb-5">
            Punti di Forza
        </p>

        <?php
        $strengths = [
            ['icon' => '⚡', 'titolo' => 'Apprendimento Rapido',
             'testo' => 'Mi adatto velocemente a nuove tecnologie e contesti, trasformando ogni sfida in opportunità di crescita.'],
            ['icon' => '🔍', 'titolo' => 'Problem Solving',
             'testo' => 'Affronto i problemi in modo sistematico, analizzando le cause radice e scegliendo soluzioni efficaci.'],
            ['icon' => '🤝', 'titolo' => 'Lavoro in Team',
             'testo' => 'Collaboro efficacemente con team multidisciplinari, come dimostrato nelle esperienze con Accenture e IBM.'],
            ['icon' => '🎯', 'titolo' => 'Attenzione al Dettaglio',
             'testo' => 'Curo ogni aspetto del lavoro, dalla qualità tecnica del codice all\'esperienza utente finale.'],
            ['icon' => '🛠️', 'titolo' => 'Autonomia Operativa',
             'testo' => 'Gestisco task in autonomia, organizzo le priorità e rispetto le scadenze anche in contesti complessi.'],
        ];
        foreach ($strengths as $s):
        ?>
        <div class="strength-card rounded-xl px-5 py-4 mb-4">
            <div class="flex items-start gap-3">
                <span class="text-2xl shrink-0 mt-0.5"><?= $s['icon'] ?></span>
                <div>
                    <p class="font-semibold text-paper mb-1"><?= htmlspecialchars($s['titolo']) ?></p>
                    <p class="text-muted text-sm leading-relaxed"><?= htmlspecialchars($s['testo']) ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </aside>

</main>

<!-- SEZIONE CERTIFICAZIONI (dal DB)-->
<section class="px-6 md:px-12 pb-16 fade-up fade-up-delay-2">

    <p class="text-xs font-mono text-muted uppercase tracking-widest mb-8">Certificazioni</p>

    <div class="grid md:grid-cols-2 gap-10">

        <!-- Certificazioni Informatiche -->
        <div>
            <p class="text-sm font-mono text-accent mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18"/>
                </svg>
                Informatiche
            </p>
            <div class="space-y-3">
                <?php foreach ($cert_informatiche as $c): ?>
                <div class="bg-card border border-white/08 rounded-xl px-5 py-4
                            flex items-center justify-between gap-4
                            hover:border-accent/30 transition-colors">
                    <div>
                        <p class="text-paper font-medium text-sm"><?= htmlspecialchars($c['tipologia']) ?></p>
                        <p class="text-muted text-xs mt-0.5 font-mono"><?= htmlspecialchars($c['ente_cert']) ?></p>
                    </div>
                    <div class="text-right shrink-0">
                        <?php if ($c['livello']): ?>
                        <span class="inline-block text-xs font-mono text-accent border border-accent/40
                                     rounded px-2 py-0.5 mb-1">
                            <?= htmlspecialchars($c['livello']) ?>
                        </span><br>
                        <?php endif; ?>
                        <span class="text-muted text-xs font-mono"><?= $c['anno'] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Certificazioni Linguistiche -->
        <div>
            <p class="text-sm font-mono text-accent mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                </svg>
                Linguistiche
            </p>
            <div class="space-y-3">
                <?php foreach ($cert_linguistiche as $c): ?>
                <div class="bg-card border border-white/08 rounded-xl px-5 py-4
                            flex items-center justify-between gap-4
                            hover:border-accent/30 transition-colors">
                    <div>
                        <p class="text-paper font-medium text-sm"><?= htmlspecialchars($c['tipologia']) ?></p>
                        <p class="text-muted text-xs mt-0.5 font-mono"><?= htmlspecialchars($c['ente_cert']) ?></p>
                    </div>
                    <div class="text-right shrink-0">
                        <?php if ($c['livello']): ?>
                        <span class="inline-block text-xs font-mono text-accent border border-accent/40
                                     rounded px-2 py-0.5 mb-1">
                            <?= htmlspecialchars($c['livello']) ?>
                        </span><br>
                        <?php endif; ?>
                        <span class="text-muted text-xs font-mono"><?= $c['anno'] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<!--CALL TO ACTION-->
<div class="px-6 md:px-12 pb-16 text-center fade-up fade-up-delay-3">
    <a href="index.php"
       class="inline-flex items-center gap-3 px-8 py-4 rounded-full
              bg-accent text-white font-semibold hover:bg-accent/80
              transition-colors duration-200 shadow-lg shadow-accent/20">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Esplora i miei Progetti FSL
    </a>
</div>

<?php include 'includes/footer.php'; ?>