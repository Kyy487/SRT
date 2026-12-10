import './bootstrap';

import Alpine from 'alpinejs';
import { initImageUploadCompression } from './image-upload-compressor';

window.Alpine = Alpine;

Alpine.start();
initImageUploadCompression();

if ('serviceWorker' in navigator && window.isSecureContext && !import.meta.hot) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', {
            scope: '/',
            updateViaCache: 'none',
        }).catch(() => {
            // Service worker registration failure should not block the app.
        });
    });
}
