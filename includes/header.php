<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle ?? 'Portfolio FSL') ?></title>

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display : ['Bebas Neue', 'sans-serif'],
                        body    : ['DM Sans', 'sans-serif'],
                        mono    : ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        bg     : '#f8f6f1',
                        surface: '#ffffff',
                        ink    : '#111111',
                        muted  : '#888880',
                        border : '#e2ddd6',
                        accent : '#111111',
                        card   : '#ffffff',
                        paper  : '#111111',
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,600;1,9..40,300&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />

    <!-- Stili personalizzati -->
    <link rel="stylesheet" href="css/style.css" />
</head>
<body class="bg-bg text-ink font-body min-h-screen flex flex-col">

<!-- NAVBAR-->
<header class="nav-bar sticky top-0 z-50 flex items-center justify-between px-6 md:px-12 py-4">

    <!-- Logo -->
    <a href="index.php" class="flex items-center gap-3 group">
        <div class="w-8 h-8 bg-ink rounded-sm flex items-center justify-center font-display text-white text-lg leading-none select-none">
            F
        </div>
        <span class="font-display text-2xl tracking-widest text-ink">
            FSL<span class="text-muted">.</span>
        </span>
    </a>

    <!-- Profilo "Chi Sono" -->
    <a href="Profilo.php"
       class="flex items-center gap-3 group px-4 py-2 rounded-sm border border-border
              hover:border-ink hover:bg-white transition-all duration-200">
        <div class="w-7 h-7 rounded-full overflow-hidden ring-1 ring-border bg-border
                    flex items-center justify-center text-xs font-semibold text-muted">
            <img src="assets/profilo.jpg"
                 alt="Foto profilo"
                 class="w-full h-full object-cover"
                 onerror="this.style.display='none';this.parentElement.innerHTML='CS'" />
        </div>
        <span class="text-sm font-body font-medium text-muted group-hover:text-ink
                     transition-colors duration-200 tracking-wide">
            Chi Sono
        </span>
    </a>
</header>