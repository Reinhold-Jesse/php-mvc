<?php
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold mb-6 text-slate-800 dark:text-slate-200">
        <?= htmlspecialchars($title ?? 'Willkommen') ?>
    </h1>
    
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-8 mb-6">
        <p class="text-lg text-slate-700 dark:text-slate-300 mb-4">
            <?= htmlspecialchars($message ?? '') ?>
        </p>
        
        <div class="mt-6 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                <span class="text-slate-600 dark:text-slate-400">PHP MVC-Architektur</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                <span class="text-slate-600 dark:text-slate-400">Vite für Asset-Bundling</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                <span class="text-slate-600 dark:text-slate-400">TailwindCSS für Styling</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                <span class="text-slate-600 dark:text-slate-400">Alpine.js für Interaktivität</span>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-8" x-data="{ count: 0 }">
        <h2 class="text-2xl font-semibold mb-4 text-slate-800 dark:text-slate-200">
            Alpine.js Demo
        </h2>
        <p class="text-slate-600 dark:text-slate-400 mb-4">
            Klicken Sie auf den Button, um Alpine.js zu testen:
        </p>
        <div class="flex items-center gap-4">
            <button 
                @click="count--"
                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">
                -
            </button>
            <span class="text-2xl font-bold text-slate-800 dark:text-slate-200" x-text="count"></span>
            <button 
                @click="count++"
                class="px-4 py-2 bg-teal-500 text-white rounded hover:bg-teal-600 transition">
                +
            </button>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>

