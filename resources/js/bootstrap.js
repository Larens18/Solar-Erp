// Keep only this one – the Pusher version
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,   // e.g. 'eu', 'ap1', 'us2' …
    forceTLS: false,           // ← keep false on localhost / http
                               // change to true on production / https

    authEndpoint: '/broadcasting/auth',

    // withCredentials: true,  // ← optional – keep only if you have CORS/cookie issues
                               // usually not needed for session-based Laravel

    auth: {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            // 'Authorization': 'Bearer ' + yourToken,   // only if using API tokens / Sanctum SPA
        }
    }
});

// Rest of your code (Alpine etc.)
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();
