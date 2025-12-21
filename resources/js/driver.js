import 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';
import $ from 'jquery';
import DataTable from 'datatables.net-bs5';

// Set jQuery globally
window.$ = $;
window.jQuery = $;

// Initialize DataTables
$(document).ready(function() {
    if ($.fn.DataTable) {
        $('.data-table').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.1/i18n/id.json'
            },
            pageLength: 10,
            responsive: true
        });
    }
});

// CSRF Token Setup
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
        url: '/driver/status/update',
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

// Location Update
function updateLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                $.ajax({
                    url: '/driver/location/update',
                    method: 'POST',
                    data: {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude
                    },
                    success: function(response) {
                        console.log('Lokasi diperbarui');
                    },
                    error: function(xhr) {
                        console.error('Gagal update lokasi:', xhr.responseJSON);
                    }
                });
            },
            function(error) {
                console.error('Gagal mendapatkan lokasi:', error);
            }
        );
    }
}

// Update location every 30 seconds
let locationInterval = setInterval(updateLocation, 30000);

// Stop location updates when page is hidden
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        clearInterval(locationInterval);
    } else {
        locationInterval = setInterval(updateLocation, 30000);
    }
});

// Toast Notification
function showToast(message, type = 'info') {
    // Create toast container if not exists
    if ($('.toast-container').length === 0) {
        $('body').append('<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055"></div>');
    }
    
    const toastId = 'toast-' + Date.now();
    const toast = $(`
        <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" 
             role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `);
    
    $('.toast-container').append(toast);
    const bsToast = new bootstrap.Toast(toast[0]);
    bsToast.show();
    
    toast.on('hidden.bs.toast', function() {
        $(this).remove();
    });
}

// Auto Refresh for Available Queues
let autoRefreshInterval;

function startAutoRefresh() {
    autoRefreshInterval = setInterval(function() {
        if($('#autoRefreshToggle').is(':checked')) {
            $('#filterForm').submit();
        }
    }, 30000);
}

function stopAutoRefresh() {
    clearInterval(autoRefreshInterval);
}

$(document).on('change', '#autoRefreshToggle', function() {
    if($(this).is(':checked')) {
        startAutoRefresh();
    } else {
        stopAutoRefresh();
    }
});

// Confirm Actions
$(document).on('submit', 'form[data-confirm]', function(e) {
    const message = $(this).data('confirm');
    if (message && !confirm(message)) {
        e.preventDefault();
    }
});

// Initialize when page loads
$(function() {
    // Initialize DataTables
    if ($.fn.DataTable) {
        $('.data-table').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.1/i18n/id.json'
            },
            pageLength: 10,
            responsive: true
        });
    }
    
    // Auto refresh for available queues page
    if ($('#autoRefreshToggle').length > 0 && $('#autoRefreshToggle').is(':checked')) {
        startAutoRefresh();
    }
    
    // Get initial location
    updateLocation();
});