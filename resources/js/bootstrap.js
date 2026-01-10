// resources/js/bootstrap.js - VERSI DIPERBAIKI
import axios from 'axios';
window.axios = axios;

// Setup Axios headers
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// CSRF Token
const token = document.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

// Import Echo configuration
import './echo';
