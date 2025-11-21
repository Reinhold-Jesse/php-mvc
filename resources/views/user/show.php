<?php
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold mb-6 text-slate-800 dark:text-slate-200">
        <?= htmlspecialchars($title ?? 'Benutzer Details') ?>
    </h1>
    
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-8">
        <p class="text-lg text-slate-700 dark:text-slate-300 mb-4">
            <?= htmlspecialchars($message ?? '') ?>
        </p>
        
        <div class="mt-6">
            <p class="text-slate-600 dark:text-slate-400">
                Diese Route demonstriert Symfony Routing mit URL-Parametern.
            </p>
            <p class="text-sm text-slate-500 dark:text-slate-500 mt-2">
                Route: <code class="bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded">/user/{id}</code>
            </p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>

