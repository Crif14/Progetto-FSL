# 📁 Portfolio FSL — Cristian Squeo

Sito web dinamico per la visualizzazione dei percorsi **PCTO / Formazione Scuola Lavoro**, sviluppato con PHP, MySQL e Tailwind CSS.

---

### Sito Web hostato

http://lineatempofsl.infinityfree.me/?i=1

---

### Tabella `ente`
| Campo | Tipo | Descrizione |
|-------|------|-------------|
| `id` | INT AUTO_INCREMENT | Chiave primaria |
| `nome` | VARCHAR(150) | Nome dell'ente (es. Accenture) |
| `descrizione` | TEXT | Descrizione dell'ente |
| `sito_web` | VARCHAR(255) | URL sito web (opzionale) |

### Tabella `fsl`
| Campo | Tipo | Descrizione |
|-------|------|-------------|
| `id` | INT AUTO_INCREMENT | Chiave primaria |
| `titolo` | VARCHAR(200) | Titolo del percorso |
| `descrizione` | TEXT | Descrizione dettagliata |
| `data_inizio` | DATE | Data di inizio (YYYY-MM-DD) |
| `data_fine` | DATE | Data di fine (YYYY-MM-DD) |
| `id_ente` | INT | Foreign key → `ente.id` |

### Tabella `certificazione`
| Campo | Tipo | Descrizione |
|-------|------|-------------|
| `id` | INT AUTO_INCREMENT | Chiave primaria |
| `tipologia` | VARCHAR(100) | Nome della certificazione |
| `ente_cert` | VARCHAR(150) | Ente certificatore |
| `anno` | YEAR | Anno di conseguimento |
| `livello` | VARCHAR(50) | Livello (es. B2, Specialised) |
| `categoria` | ENUM | `linguistica` / `informatica` / `altro` |

---

## 📄 Pagine

| Pagina | URL | Descrizione |
|--------|-----|-------------|
| Home | `index.php` | Timeline orizzontale con tutti gli FSL raggruppati per anno scolastico |
| Profilo | `Profilo.php` | Presentazione personale, tech stack, punti di forza e certificazioni |
| Dettaglio FSL | `fsl-dettaglio.php?id=N` | Pagina dinamica con i dettagli del singolo FSL e dell'ente |
| Gestione | `gestione.php` | Pannello per aggiungere ed eliminare FSL dal database |

---

## 🛠 Tech Stack

| Tecnologia | Utilizzo |
|------------|----------|
| **PHP 8.2** | Backend, query DB, logica pagine |
| **MySQL 8.0** | Database relazionale |
| **MySQLi OO** | Connessione DB con prepared statements |
| **Tailwind CSS** | Layout e utility classes |
| **CSS custom** | Timeline, animazioni, effetti drag |
| **JavaScript** | Drag scroll timeline, modale CRUD |
| **Google Fonts** | Bebas Neue, DM Sans, JetBrains Mono |
| **Docker** | Ambiente di sviluppo locale |
| **InfinityFree** | Hosting gratuito di produzione |

---

## 👤 Autore

**Cristian Squeo**
I.T.T. Panetti-Pitagora — Bari
Percorso: Tecnico Informatica
