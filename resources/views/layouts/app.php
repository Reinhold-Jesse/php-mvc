<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'PHP MVC App' ?></title>
    
    <?php 
    // Lade helpers.php - verwende ROOT_PATH wenn verfügbar
    if (defined('ROOT_PATH')) {
        require_once ROOT_PATH . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Core' . DIRECTORY_SEPARATOR . 'helpers.php';
    } else {
        require_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Core' . DIRECTORY_SEPARATOR . 'helpers.php';
    }
    ?>
    
    <!-- Vite Assets -->
    <?php 
    $manifestPath = ROOT_PATH . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'manifest.json';
    $buildDir = ROOT_PATH . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'assets';
    
    // Prüfe ob Manifest existiert
    if (file_exists($manifestPath)) {
        // Production: Verwende Manifest
        $manifest = json_decode(file_get_contents($manifestPath), true);
        $appEntry = $manifest['resources/js/app.js'] ?? null;
        
        if ($appEntry):
            // CSS-Dateien laden
            if (isset($appEntry['css'])) {
                foreach ($appEntry['css'] as $css): 
    ?>
        <link rel="stylesheet" href="/build/<?= $css ?>">
    <?php 
                endforeach;
            }
    ?>
        <script type="module" src="/build/<?= $appEntry['file'] ?>"></script>
    <?php 
        endif;
    } elseif (is_dir($buildDir)) {
        // Fallback: Direkte Build-Dateien verwenden (wenn Manifest fehlt)
        $cssFiles = glob($buildDir . DIRECTORY_SEPARATOR . '*.css');
        $jsFiles = glob($buildDir . DIRECTORY_SEPARATOR . '*.js');
        
        foreach ($cssFiles as $css): 
            $cssName = basename($css);
    ?>
        <link rel="stylesheet" href="/build/assets/<?= $cssName ?>">
    <?php 
        endforeach;
        
        foreach ($jsFiles as $js): 
            $jsName = basename($js);
    ?>
        <script type="module" src="/build/assets/<?= $jsName ?>"></script>
    <?php 
        endforeach;
    } else {
        // Development: Vite Dev Server
    ?>
        <script type="module" src="http://localhost:5173/@vite/client"></script>
        <script type="module" src="http://localhost:5173/resources/js/app.js"></script>
    <?php 
    }
    ?>
</head>
<body class="bg-slate-200 text-slate-700 dark:bg-slate-900 dark:text-slate-300" x-data="{
    isDark: document.documentElement.classList.contains('dark'),
    init() {
        // Synchronisiere mit sessionStorage beim Initialisieren
        const sessionTheme = sessionStorage.getItem('theme');
        if (sessionTheme) {
            this.isDark = sessionTheme === 'dark';
            document.documentElement.classList.toggle('dark', this.isDark);
        }
    },
    toggle() {
        console.log('Toggle aufgerufen, aktueller Status:', this.isDark);
        this.isDark = !this.isDark;
        console.log('Neuer Status:', this.isDark);
        
        // Stelle sicher, dass die Klasse korrekt gesetzt wird
        if (this.isDark) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        
        console.log('HTML Klassen:', document.documentElement.classList.toString());
        sessionStorage.setItem('theme', this.isDark ? 'dark' : 'light');
    }
}">
    
    <div class="px-5 border-b border-slate-300 dark:border-slate-700 py-7">
        <div class="flex items-center justify-between">
            <nav class="flex items-center gap-5">
                <a href="/" class="text-lg font-semibold hover:text-teal-500 dark:hover:text-teal-400 transition">
                    Home
                </a>
                <a href="/about" class="text-lg font-semibold hover:text-teal-500 dark:hover:text-teal-400 transition">
                    Über uns
                </a>
            </nav>
            
            <button @click="toggle()"
                class="flex items-center gap-2 px-4 py-2 transition hover:text-teal-500 dark:hover:text-teal-400"
                aria-label="Toggle Dark Mode"
                x-bind:aria-label="isDark ? 'Zu Light Mode wechseln' : 'Zu Dark Mode wechseln'">
                <!-- Sun Icon -->
                <svg x-show="isDark" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 3v1m0 16v1m8.49-8.49h1M3.51 12H2.5m15.364 6.364l.707.707M5.636 5.636l-.707-.707m12.728 0l.707-.707M5.636 18.364l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>

                <!-- Moon Icon -->
                <svg x-cloak x-show="!isDark" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor"
                    viewBox="0 0 24 24">
                    <path d="M21 12.79A9 9 0 1111.21 3a7 7 0 109.79 9.79z" />
                </svg>
            </button>
        </div>
    </div>

    <main>
        <div class="container mx-auto px-5 py-10">
            <?= $content ?? '' ?>
        </div>
    </main>

    <?php 
    // JavaScript wird bereits im <head> geladen, daher hier nichts mehr nötig
    ?>
</body>
</html>

