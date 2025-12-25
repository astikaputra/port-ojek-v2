import * as bootstrap from 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';

import $ from 'jquery';

// DataTables (JANGAN factory)
import 'datatables.net-bs5';

// ================================
// GLOBAL
// ================================
window.$ = $;
window.jQuery = $;
window.bootstrap = bootstrap;

// ================================
// CSRF
// ================================
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content')
    }
});

// ================================
// DATATABLE INIT (SAFE)
// ================================
function initDataTables() {
    if ($.fn.dataTable && $('.data-table').length) {
        $('.data-table').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.1/i18n/id.json'
            },
            pageLength: 10,
            responsive: true,
            destroy: true
        });
    }
}

// ================================
// LOCATION UPDATE (OPTIONAL)
// ================================
function updateLocation() {
    if (!navigator.geolocation) return;

    navigator.geolocation.getCurrentPosition(
        pos => {
            $.post('/driver/location', {
                latitude: pos.coords.latitude,
                longitude: pos.coords.longitude
            });
        },
        () => {},
        { timeout: 5000 }
    );
}

// ================================
// TOAST
// ================================
function showToast(message, type = 'success') {
    if (!$('.toast-container').length) {
        $('body').append(
            `<div class="toast-container position-fixed top-0 end-0 p-3"></div>`
        );
    }

    const el = $(`
        <div class="toast text-white bg-${type === 'success' ? 'success' : 'danger'}">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `);

    $('.toast-container').append(el);
    new bootstrap.Toast(el[0]).show();
}

// ================================
// READY
// ================================
$(function () {
    console.log('✅ Driver JS OK');

    initDataTables();
    updateLocation();
});
