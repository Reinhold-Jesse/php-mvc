<?php
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold mb-6 text-slate-800 dark:text-slate-200">
        <?= htmlspecialchars($title ?? 'Über uns') ?>
    </h1>
    
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-8">
        <p class="text-lg text-slate-700 dark:text-slate-300 mb-6">
            <?= htmlspecialchars($message ?? '') ?>
        </p>
        
        <div class="prose dark:prose-invert max-w-none">
            <h2 class="text-2xl font-semibold mb-4 text-slate-800 dark:text-slate-200">
                Technologie-Stack
            </h2>
            
            <ul class="space-y-3 text-slate-600 dark:text-slate-400">
                <li class="flex items-start gap-2">
                    <span class="text-teal-500 mt-1">✓</span>
                    <span><strong>PHP:</strong> Backend-Sprache mit MVC-Architektur</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-teal-500 mt-1">✓</span>
                    <span><strong>Vite:</strong> Moderne Build-Tool für schnelle Entwicklung</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-teal-500 mt-1">✓</span>
                    <span><strong>TailwindCSS:</strong> Utility-First CSS Framework</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-teal-500 mt-1">✓</span>
                    <span><strong>Alpine.js:</strong> Leichtgewichtiges JavaScript Framework</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>

