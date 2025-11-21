import '../css/app.css';
import Alpine from 'alpinejs';

// Dark Mode beim Laden setzen (BEVOR Alpine.js startet)
(function () {
    const sessionTheme = sessionStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (sessionTheme === 'dark' || (!sessionTheme && prefersDark)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
})();

// Alpine.js initialisieren
window.Alpine = Alpine;

// Warte bis DOM geladen ist, falls nötig
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        Alpine.start();
    });
} else {
    Alpine.start();
}

console.log('App geladen!');

