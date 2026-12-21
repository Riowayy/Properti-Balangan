import '../css/admin.css';
import { registerAdminPopovers } from './admin-popovers.js';

document.addEventListener('alpine:init', () => registerAdminPopovers(window.Alpine), { once: true });

document.addEventListener('property-editor-map', ({ target }) => {
    import('./property-map.js').catch(() => {
        const status = target.querySelector('[data-map-status]');
        if (!status) return;
        status.textContent = 'Peta tidak dapat dimuat. Koordinat tetap dapat diisi.';
        status.hidden = false;
    });
});
