import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import jQuery from 'jquery';
import DataTable from 'datatables.net-dt';
import 'datatables.net-responsive-dt';

// Make jQuery available globally
window.$ = window.jQuery = jQuery;

// Initialize Alpine.js
window.Alpine = Alpine;
Alpine.start();

// Make Chart.js available globally
window.Chart = Chart;

// Initialize DataTables on tables with .datatable class
document.addEventListener('DOMContentLoaded', function () {
    // DataTables initialization
    document.querySelectorAll('.datatable').forEach(function (table) {
        new DataTable(table, {
            responsive: true,
            pageLength: 25,
            language: {
                search: 'অনুসন্ধান:',
                lengthMenu: '_MENU_ টি এন্ট্রি দেখান',
                info: '_TOTAL_ টির মধ্যে _START_ থেকে _END_ পর্যন্ত দেখানো হচ্ছে',
                infoEmpty: 'কোনো এন্ট্রি নেই',
                infoFiltered: '(মোট _MAX_ টি থেকে ফিল্টার করা)',
                paginate: {
                    first: 'প্রথম',
                    last: 'শেষ',
                    next: 'পরবর্তী',
                    previous: 'পূর্ববর্তী',
                },
                zeroRecords: 'কোনো তথ্য পাওয়া যায়নি',
            },
        });
    });

    // Flash message auto-dismiss
    document.querySelectorAll('[data-dismiss="alert"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            this.closest('.alert').remove();
        });
    });

    setTimeout(function () {
        document.querySelectorAll('.alert-auto-dismiss').forEach(function (alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);

    // Confirm delete forms
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(this.dataset.confirm || 'আপনি কি নিশ্চিত?')) {
                e.preventDefault();
            }
        });
    });

    // File input preview
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            const preview = document.getElementById(this.dataset.preview);
            if (preview && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // Print button
    document.querySelectorAll('[data-action="print"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            window.print();
        });
    });

    // Mobile sidebar toggle
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('-translate-x-full');
            if (overlay) overlay.classList.toggle('hidden');
        });

        if (overlay) {
            overlay.addEventListener('click', function () {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            });
        }
    }
});

// TinyMCE initialization helper
window.initTinyMCE = function (selector = '.tinymce-editor') {
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: selector,
            height: 300,
            menubar: false,
            plugins: 'lists link image table code',
            toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image table | code',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; }',
        });
    }
};

// Chart.js default configuration for Bangladesh locale
if (window.Chart) {
    Chart.defaults.font.family = "'Inter', 'Noto Sans Bengali', sans-serif";
    Chart.defaults.color = '#374151';
    Chart.defaults.plugins.legend.position = 'bottom';
}

// Utility: Format number as BDT
window.formatBDT = function (amount) {
    return '৳' + parseFloat(amount).toLocaleString('en-BD', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
};

// Utility: Format date as DD/MM/YYYY
window.formatDate = function (dateStr) {
    const date = new Date(dateStr);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    return `${day}/${month}/${year}`;
};
