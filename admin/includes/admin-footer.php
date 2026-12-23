<?php
// ========================================================
// ADMIN FOOTER SHELL
// Exact scripts from frontend/admin/dashboard.html
// ========================================================
?>
        </main>
    </div> <!-- End dashboard-container -->

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/custom-alert.js"></script>
    <!-- Admin UI Interaction Script -->
    <script src="<?php echo BASE_URL; ?>/admin/assets/script.js"></script>

    <script>
        // Global Table Search helper (keeps Educators/Students/Dashboard tables filtering live)
        function filterAdminContent(val) {
            val = val.toLowerCase().trim();
            const rows = document.querySelectorAll('.data-table tbody tr, .activity-table tbody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(val) ? '' : 'none';
            });
        }

        // Ctrl+K Global Admin Search Dropdown
        (function initAdminGlobalSearch() {
            const input = document.getElementById('adminGlobalSearchInput');
            const box = document.getElementById('adminGlobalSearchResults');
            const wrap = document.getElementById('adminGlobalSearchWrap');
            if (!input || !box || !wrap) return;

            const searchEndpoint = <?php echo json_encode(BASE_URL . '/admin/handlers/global-search.php'); ?>;
            let debounceTimer = null;
            let activeIdx = -1;

            function esc(str) {
                const d = document.createElement('div');
                d.textContent = str || '';
                return d.innerHTML;
            }

            function closeBox() {
                box.style.display = 'none';
                activeIdx = -1;
            }

            function highlightItem() {
                const items = box.querySelectorAll('.global-search-item');
                items.forEach((el, idx) => {
                    el.style.background = idx === activeIdx ? '#eff6ff' : '';
                });
            }

            function renderResults(results, query) {
                if (!query) {
                    closeBox();
                    return;
                }
                if (!results || results.length === 0) {
                    box.innerHTML = '<div style="padding: 16px; text-align: center; color: #64748b; font-size: 0.85rem;">No matches found for "<strong>' + esc(query) + '</strong>"</div>';
                    box.style.display = 'block';
                    activeIdx = -1;
                    return;
                }

                let html = '';
                let lastGroup = '';
                results.forEach((r) => {
                    if (r.group !== lastGroup) {
                        lastGroup = r.group;
                        html += '<div style="padding: 6px 10px 4px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #64748b;">' + esc(r.group) + '</div>';
                    }
                    html += '<a href="' + esc(r.url) + '" class="global-search-item" style="display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 8px; text-decoration: none; color: #0f172a; transition: background 0.15s;" onmouseenter="this.style.background=\'#eff6ff\'" onmouseleave="this.style.background=\'\'">'
                          + '<span style="width: 30px; height: 30px; border-radius: 7px; background: #f1f5f9; color: #002b7f; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.82rem;"><i class="fa-solid ' + esc(r.icon || 'fa-arrow-right') + '"></i></span>'
                          + '<span style="min-width: 0; flex: 1;">'
                          + '<span style="display: block; font-size: 0.85rem; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">' + esc(r.title) + '</span>'
                          + '<span style="display: block; font-size: 0.75rem; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">' + esc(r.subtitle) + '</span>'
                          + '</span>'
                          + '</a>';
                });
                box.innerHTML = html;
                box.style.display = 'block';
                activeIdx = -1;
            }

            input.addEventListener('input', function () {
                const q = input.value.trim();
                if (!q) {
                    closeBox();
                    return;
                }
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    fetch(searchEndpoint + '?q=' + encodeURIComponent(q), { credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(data => {
                            if (data && data.success) {
                                renderResults(data.results, q);
                            }
                        })
                        .catch(() => {});
                }, 180);
            });

            input.addEventListener('keydown', function (e) {
                const items = box.querySelectorAll('.global-search-item');
                if (e.key === 'Escape') {
                    closeBox();
                    input.blur();
                    return;
                }
                if (box.style.display !== 'block' || items.length === 0) return;

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeIdx = (activeIdx + 1) % items.length;
                    highlightItem();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeIdx = (activeIdx - 1 + items.length) % items.length;
                    highlightItem();
                } else if (e.key === 'Enter' && activeIdx >= 0 && items[activeIdx]) {
                    e.preventDefault();
                    window.location.href = items[activeIdx].getAttribute('href');
                }
            });

            document.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    input.focus();
                    input.select();
                }
            });

            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target)) {
                    closeBox();
                }
            });
        })();

        // ========================================================
        // GLOBAL TOASTER NOTIFICATION ENGINE
        // ========================================================
        function escapeToastHtml(str) {
            if (!str) return '';
            const p = document.createElement('p');
            p.textContent = str;
            return p.innerHTML;
        }

        window.showToast = function(message, type = 'success', title = '') {
            if (!message) return;

            let container = document.getElementById('adminToastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'adminToastContainer';
                container.className = 'admin-toast-container';
                document.body.appendChild(container);
            }

            if (!title) {
                title = type === 'success' ? 'Success' : (type === 'error' ? 'Notice' : (type === 'warning' ? 'Warning' : 'Information'));
            }

            const iconMap = {
                success: 'fa-solid fa-check',
                error: 'fa-solid fa-triangle-exclamation',
                warning: 'fa-solid fa-circle-exclamation',
                info: 'fa-solid fa-circle-info'
            };

            const iconClass = iconMap[type] || iconMap.info;

            const toast = document.createElement('div');
            toast.className = `admin-toast toast-${type}`;
            toast.innerHTML = `
                <div class="toast-icon-badge">
                    <i class="${iconClass}"></i>
                </div>
                <div class="toast-body">
                    <div class="toast-header-text">${escapeToastHtml(title)}</div>
                    <div class="toast-message-text">${escapeToastHtml(message)}</div>
                </div>
                <button type="button" class="toast-close-btn" aria-label="Close" title="Dismiss">&times;</button>
            `;

            container.appendChild(toast);

            const duration = 4500;
            let timerId = setTimeout(dismiss, duration);

            toast.addEventListener('mouseenter', () => {
                if (timerId) clearTimeout(timerId);
            });

            toast.addEventListener('mouseleave', () => {
                timerId = setTimeout(dismiss, duration);
            });

            function dismiss() {
                if (timerId) clearTimeout(timerId);
                toast.style.animation = 'toastSlideOut 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards';
                toast.addEventListener('animationend', () => {
                    toast.remove();
                }, { once: true });
            }

            toast.querySelector('.toast-close-btn').addEventListener('click', dismiss);
        };

        // Custom override for native browser alert in admin
        if (!window.nativeAlert) {
            window.nativeAlert = window.alert;
        }
        window.alert = function (msg) {
            if (typeof window.showToast === 'function') {
                return window.showToast(msg, 'warning');
            }
            return window.nativeAlert ? window.nativeAlert(msg) : null;
        };

        // Automatically convert any server-rendered flash message to a floating toast (once)
        (function processFlashToasts() {
            const shownKeys = new Set();
            const run = () => {
                const staticFlashes = document.querySelectorAll('.flash-toast');
                staticFlashes.forEach(flash => {
                    const isError = flash.classList.contains('flash-error');
                    const type = isError ? 'error' : 'success';
                    let msg = '';
                    const innerDiv = flash.querySelector('div');
                    if (innerDiv) {
                        msg = (innerDiv.textContent || '').replace(/[\u2713\u2714\u2716\u2717]/g, '').trim();
                    } else {
                        msg = (flash.textContent || '').replace(/[×&times;]/g, '').trim();
                    }

                    flash.remove();

                    const dedupKey = type + '::' + msg;
                    if (msg && !shownKeys.has(dedupKey)) {
                        shownKeys.add(dedupKey);
                        window.showToast(msg, type);
                    }
                });
            };

            run();
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', run, { once: true });
            }
        })();
    </script>
</body>
</html>
