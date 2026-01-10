import './bootstrap';

import Alpine from 'alpinejs';
// resources/js/app.js
import 'bootstrap/dist/css/bootstrap.min.css';
//import 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';

import $ from 'jquery';
import DataTable from 'datatables.net-bs5';

// Set jQuery globally
window.$ = $;
window.jQuery = $;

// Initialize DataTables
$(document).ready(function() {
    $('.data-table').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.1/i18n/id.json'
        },
        pageLength: 10,
        responsive: true
    });
});

// CSRF Token Setup for AJAX
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Status Change Handler
$(document).on('click', '.status-change', function(e) {
    e.preventDefault();
    
    const status = $(this).data('status');
    const statusLabels = {
        'available': 'Tersedia',
        'busy': 'Sibuk',
        'break': 'Istirahat',
        'offline': 'Offline'
    };
    
    $.ajax({
        url: $('#current-status').data('url'), // Anda perlu menambahkan data-url di elemen dengan id current-status
        method: 'POST',
        data: { status: status },
        success: function(response) {
            if(response.success) {
                $('#current-status').text(statusLabels[status]);
                
                // Update badge in sidebar
                const badge = $('.status-badge');
                badge.removeClass('status-available status-busy status-break status-offline');
                badge.addClass('status-' + status);
                badge.text(statusLabels[status]);
                
                // Show success message
                showToast('Status berhasil diubah', 'success');
            }
        },
        error: function(xhr) {
            showToast(xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
        }
    });
});

// Toast Notification
function showToast(message, type = 'info') {
    // Buat elemen toast
    const toast = $(`
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" 
             role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `);
    
    // Tambahkan ke container toast
    $('.toast-container').append(toast);
    const bsToast = new bootstrap.Toast(toast[0]);
    bsToast.show();
    
    // Hapus toast setelah hilang
    toast.on('hidden.bs.toast', function() {
        $(this).remove();
    });
}

window.Alpine = Alpine;

Alpine.start();

