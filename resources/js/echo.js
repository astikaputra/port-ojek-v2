// resources/js/echo.js
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Set Pusher to window
window.Pusher = Pusher;

// Get environment variables
const reverbKey = import.meta.env.VITE_REVERB_APP_KEY || 'local';
const reverbHost = import.meta.env.VITE_REVERB_HOST || window.location.hostname;
const reverbPort = import.meta.env.VITE_REVERB_PORT || 8080;
const reverbScheme = import.meta.env.VITE_REVERB_SCHEME || 'http';

// Initialize Echo
window.Echo = new Echo({
    broadcaster: 'reverb',
    key: reverbKey,
    wsHost: reverbHost,
    wsPort: reverbPort,
    wssPort: reverbPort === 80 ? 443 : reverbPort,
    forceTLS: reverbScheme === 'https',
    enabledTransports: ['ws', 'wss'],
    disableStats: true,
    cluster: 'mt1', // Required for Pusher compatibility
});

console.log('Echo initialized for Reverb:', {
    host: reverbHost,
    port: reverbPort,
    scheme: reverbScheme
});