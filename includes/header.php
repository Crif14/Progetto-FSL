<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle ?? 'Portfolio FSL') ?></title>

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
                        bg     : '#f4f6f9',
                        surface: '#ffffff',
                        ink    : '#1a1f2e',
                        muted  : '#6b7280',
                        border : '#dce3ee',
                        accent : '#1e3a5f',
                        accent2: '#2d5a8e',
                        tagbg  : '#e8eef7',
                        card   : '#ffffff',
                        paper  : '#1a1f2e',
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,600;1,9..40,300&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
</head>
<body class="bg-bg text-ink font-body min-h-screen flex flex-col">

<header class="nav-bar sticky top-0 z-50 flex items-center justify-between px-6 md:px-12 py-4">

    <!-- Logo -->
    <a href="index.php" class="flex items-center gap-3 group">
        <span class="font-display text-2xl tracking-widest text-ink">
            FSL
        </span>
    </a>

    <!-- Profilo -->
    <a href="Profilo.php"
       class="flex items-center gap-2.5 group px-4 py-2 rounded-full border border-border
              bg-surface hover:border-accent hover:shadow-sm transition-all duration-200">
        <div class="w-7 h-7 rounded-full overflow-hidden ring-2 ring-tagbg
                    flex items-center justify-center text-xs font-bold text-accent bg-tagbg">
            <img src="assets\immagineProfilo.jpg"
                 alt="Foto profilo"
                 class="w-full h-full object-cover"
                 onerror="this.style.display='none';this.parentElement.innerHTML='CS'" />
        </div>
        <span class="text-sm font-medium text-muted group-hover:text-accent
                     transition-colors duration-200 tracking-wide">
            Chi Sono
        </span>
    </a>
</header>