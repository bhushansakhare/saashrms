/**
 * HRMS SaaS Platform - Main JavaScript
 */
var HRMS = (function() {
    'use strict';

    // Sidebar Toggle
    function toggleSidebar() {
        var sidebar = document.getElementById('sidebar');
        var overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    }

    // Submenu Toggle
    function toggleSubmenu(el) {
        var submenu = el.nextElementSibling;
        if (submenu) {
            submenu.classList.toggle('open');
            var arrow = el.querySelector('.arrow');
            if (arrow) arrow.style.transform = submenu.classList.contains('open') ? 'rotate(180deg)' : '';
        }
    }

    // Dropdown Toggle
    function toggleDropdown(id) {
        var el = document.getElementById(id);
        var menu = el.querySelector('.dropdown-menu');
        // Close all other dropdowns
        document.querySelectorAll('.dropdown-menu.show').forEach(function(m) {
            if (m !== menu) m.classList.remove('show');
        });
        menu.classList.toggle('show');
    }

    // Close dropdowns on outside click
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu.show').forEach(function(m) {
                m.classList.remove('show');
            });
        }
    });

    // Flash Messages - auto dismiss
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        });
    }, 5000);

    // Modal System
    function openModal(id) {
        var modal = document.getElementById(id);
        if (modal) modal.classList.add('show');
    }

    function closeModal(id) {
        var modal = document.getElementById(id);
        if (modal) modal.classList.remove('show');
    }

    // Close modal on overlay click
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-overlay')) {
            e.target.classList.remove('show');
        }
    });

    // Close modal on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.show').forEach(function(m) {
                m.classList.remove('show');
            });
        }
    });

    // Form Validation
    function validateForm(formId) {
        var form = document.getElementById(formId);
        if (!form) return true;
        var valid = true;
        form.querySelectorAll('.form-error').forEach(function(e) { e.remove(); });
        form.querySelectorAll('[required]').forEach(function(field) {
            if (!field.value.trim()) {
                valid = false;
                showFieldError(field, 'This field is required');
            }
        });
        form.querySelectorAll('[type="email"]').forEach(function(field) {
            if (field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
                valid = false;
                showFieldError(field, 'Enter a valid email');
            }
        });
        return valid;
    }

    function showFieldError(field, msg) {
        var err = document.createElement('div');
        err.className = 'form-error';
        err.textContent = msg;
        field.parentNode.appendChild(err);
        field.classList.add('is-invalid');
    }

    // Prevent double submit
    document.addEventListener('submit', function(e) {
        var form = e.target;
        var btn = form.querySelector('[type="submit"]');
        if (btn && !btn.disabled) {
            btn.disabled = true;
            btn.dataset.originalText = btn.textContent;
            btn.textContent = 'Processing...';
            setTimeout(function() {
                btn.disabled = false;
                btn.textContent = btn.dataset.originalText;
            }, 5000);
        }
    });

    // Table Search
    function initTableSearch() {
        var searchInputs = document.querySelectorAll('.table-search');
        searchInputs.forEach(function(input) {
            input.addEventListener('keyup', function() {
                var term = this.value.toLowerCase();
                var table = document.querySelector('.searchable-table');
                if (!table) return;
                table.querySelectorAll('tbody tr').forEach(function(row) {
                    var text = row.textContent.toLowerCase();
                    row.style.display = text.indexOf(term) > -1 ? '' : 'none';
                });
            });
        });
    }

    // AJAX Helper
    function ajaxRequest(url, method, data, callback) {
        var xhr = new XMLHttpRequest();
        xhr.open(method, url, true);
        var csrfMeta = document.querySelector('meta[name="csrf-token"]');
        if (csrfMeta) {
            xhr.setRequestHeader('X-CSRF-Token', csrfMeta.getAttribute('content'));
        }
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                var response;
                try { response = JSON.parse(xhr.responseText); } catch(e) { response = xhr.responseText; }
                callback(xhr.status, response);
            }
        };
        if (method === 'GET') {
            xhr.send();
        } else {
            if (data instanceof FormData) {
                xhr.send(data);
            } else {
                xhr.setRequestHeader('Content-Type', 'application/json');
                xhr.send(JSON.stringify(data));
            }
        }
    }

    // Notifications
    function loadNotifications() {
        ajaxRequest(getBaseUrl() + '/api/notifications.php', 'GET', null, function(status, data) {
            if (status === 200 && data && data.success) {
                var badge = document.getElementById('notifCount');
                var list = document.getElementById('notifList');
                if (data.unread_count > 0) {
                    badge.textContent = data.unread_count;
                    badge.style.display = 'inline';
                } else {
                    badge.style.display = 'none';
                }
                if (data.notifications && data.notifications.length > 0 && list) {
                    list.innerHTML = '';
                    data.notifications.forEach(function(n) {
                        list.innerHTML += '<a class="dropdown-item' + (n.is_read == 0 ? ' fw-600' : '') + '" href="javascript:void(0)" onclick="HRMS.markNotificationRead(' + n.id + ')">' +
                            '<small class="text-muted">' + n.time_ago + '</small><br>' + n.title + '</a>';
                    });
                }
            }
        });
    }

    function markNotificationRead(id) {
        ajaxRequest(getBaseUrl() + '/api/notifications.php?mark_read=' + id, 'GET', null, function() {
            loadNotifications();
        });
    }

    function markAllNotificationsRead() {
        ajaxRequest(getBaseUrl() + '/api/notifications.php?mark_all_read=1', 'GET', null, function() {
            loadNotifications();
        });
    }

    // Confirm Delete
    function confirmDelete(url, itemName) {
        if (confirm('Are you sure you want to delete "' + (itemName || 'this item') + '"? This action cannot be undone.')) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            var csrfMeta = document.querySelector('meta[name="csrf-token"]');
            if (csrfMeta) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'csrf_token';
                input.value = csrfMeta.getAttribute('content');
                form.appendChild(input);
            }
            var del = document.createElement('input');
            del.type = 'hidden'; del.name = 'delete'; del.value = '1';
            form.appendChild(del);
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Tabs
    function initTabs() {
        document.querySelectorAll('.tab-item').forEach(function(tab) {
            tab.addEventListener('click', function() {
                var target = this.dataset.tab;
                var parent = this.closest('.card, .tab-container, main');
                if (!parent) parent = document.body;
                parent.querySelectorAll('.tab-item').forEach(function(t) { t.classList.remove('active'); });
                parent.querySelectorAll('.tab-content').forEach(function(c) { c.classList.remove('active'); });
                this.classList.add('active');
                var content = document.getElementById(target);
                if (content) content.classList.add('active');
            });
        });
    }

    // Password Toggle
    function togglePasswordVisibility(fieldId) {
        var field = document.getElementById(fieldId);
        var btn = field.nextElementSibling;
        if (field.type === 'password') {
            field.type = 'text';
            if (btn) btn.textContent = 'Hide';
        } else {
            field.type = 'password';
            if (btn) btn.textContent = 'Show';
        }
    }

    // Print Section
    function printSection(elementId) {
        var content = document.getElementById(elementId);
        if (!content) return;
        var win = window.open('', '_blank');
        win.document.write('<html><head><title>Print</title>');
        win.document.write('<link rel="stylesheet" href="' + getBaseUrl() + '/assets/css/style.css">');
        win.document.write('</head><body style="padding:20px;">');
        win.document.write(content.innerHTML);
        win.document.write('</body></html>');
        win.document.close();
        setTimeout(function() { win.print(); }, 500);
    }

    // Format Date
    function formatDate(dateStr) {
        if (!dateStr) return '-';
        var d = new Date(dateStr);
        var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
    }

    // Get base URL
    function getBaseUrl() {
        var scripts = document.querySelectorAll('script[src*="app.js"]');
        if (scripts.length > 0) {
            return scripts[0].src.replace('/assets/js/app.js', '');
        }
        return window.location.origin + '/saashrms';
    }

    // File Preview
    function previewImage(input, previewId) {
        var preview = document.getElementById(previewId);
        if (input.files && input.files[0] && preview) {
            var reader = new FileReader();
            reader.onload = function(e) { preview.src = e.target.result; preview.style.display = 'block'; };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Responsive Tables: auto-add data-label to td cells from thead + status coloring
    function initResponsiveTables() {
        document.querySelectorAll('.data-table').forEach(function(table) {
            var headers = [];
            table.querySelectorAll('thead th').forEach(function(th) {
                headers.push(th.textContent.trim());
            });
            if (headers.length === 0) return;
            table.querySelectorAll('tbody tr').forEach(function(row) {
                var tds = row.querySelectorAll('td');
                tds.forEach(function(td, i) {
                    if (headers[i]) {
                        td.setAttribute('data-label', headers[i]);
                    }
                    // Find status badge and color the card's left border
                    var badge = td.querySelector('.badge');
                    if (badge && (headers[i] === 'Status' || headers[i] === 'status')) {
                        if (badge.classList.contains('badge-success')) {
                            row.classList.add('card-status-success');
                        } else if (badge.classList.contains('badge-danger')) {
                            row.classList.add('card-status-danger');
                        } else if (badge.classList.contains('badge-warning')) {
                            row.classList.add('card-status-warning');
                        } else if (badge.classList.contains('badge-info')) {
                            row.classList.add('card-status-info');
                        }
                    }
                });
                // Make the first td bold as the card "title"
                if (tds.length > 0) {
                    tds[0].classList.add('card-row-title');
                }
            });
        });
    }

    // Init
    document.addEventListener('DOMContentLoaded', function() {
        initTableSearch();
        initTabs();
        initResponsiveTables();
    });

    // Public API
    return {
        toggleSidebar: toggleSidebar,
        toggleSubmenu: toggleSubmenu,
        toggleDropdown: toggleDropdown,
        openModal: openModal,
        closeModal: closeModal,
        validateForm: validateForm,
        ajaxRequest: ajaxRequest,
        loadNotifications: loadNotifications,
        markNotificationRead: markNotificationRead,
        markAllNotificationsRead: markAllNotificationsRead,
        confirmDelete: confirmDelete,
        togglePasswordVisibility: togglePasswordVisibility,
        printSection: printSection,
        formatDate: formatDate,
        previewImage: previewImage,
        getBaseUrl: getBaseUrl
    };
})();

// Global shortcuts
function toggleSidebar() { HRMS.toggleSidebar(); }
function toggleSubmenu(el) { HRMS.toggleSubmenu(el); }
function toggleDropdown(id) { HRMS.toggleDropdown(id); }
function openModal(id) { HRMS.openModal(id); }
function closeModal(id) { HRMS.closeModal(id); }
function confirmDelete(url, name) { HRMS.confirmDelete(url, name); }
function togglePasswordVisibility(id) { HRMS.togglePasswordVisibility(id); }
function loadNotifications() { HRMS.loadNotifications(); }
function markAllNotificationsRead() { HRMS.markAllNotificationsRead(); }
