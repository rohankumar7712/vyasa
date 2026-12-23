/**
 * VYASA - CUSTOM ALERT & TOAST SYSTEM
 * Replaces native browser alert popups with branded, accessible dialogs & toasts
 */

(function (window, document) {
    'use strict';

    // Helper: auto-detect message sentiment if type is not provided
    function detectType(message) {
        if (!message) return 'info';
        const lower = String(message).toLowerCase();
        if (lower.includes('thank') || lower.includes('success') || lower.includes('subscribed') || lower.includes('booked') || lower.includes('saved') || lower.includes('welcome')) {
            return 'success';
        }
        if (lower.includes('error') || lower.includes('fail') || lower.includes('invalid') || lower.includes('expired') || lower.includes('wrong') || lower.includes('unable')) {
            return 'error';
        }
        if (lower.includes('warning') || lower.includes('please select') || lower.includes('exceeds') || lower.includes('limit')) {
            return 'warning';
        }
        return 'info';
    }

    function getDefaultTitle(type) {
        switch (type) {
            case 'success': return 'Success!';
            case 'error':   return 'Attention';
            case 'warning': return 'Notice';
            default:        return 'Vyasa International School';
        }
    }

    function getIconHtml(type) {
        switch (type) {
            case 'success':
                return '<i class="fa-solid fa-check"></i>';
            case 'error':
                return '<i class="fa-solid fa-xmark"></i>';
            case 'warning':
                return '<i class="fa-solid fa-triangle-exclamation"></i>';
            default:
                return '<i class="fa-solid fa-circle-info"></i>';
        }
    }

    // ==========================================
    // 1. MODAL CUSTOM ALERT (Replaces window.alert)
    // ==========================================
    let alertOverlay = null;
    let alertResolve = null;

    function ensureAlertDom() {
        if (alertOverlay) return;

        alertOverlay = document.createElement('div');
        alertOverlay.className = 'vyasa-alert-overlay';
        alertOverlay.setAttribute('role', 'dialog');
        alertOverlay.setAttribute('aria-modal', 'true');
        alertOverlay.innerHTML = `
            <div class="vyasa-alert-modal">
                <div class="vyasa-alert-icon-wrapper" id="vyasaAlertIcon"></div>
                <h3 class="vyasa-alert-title" id="vyasaAlertTitle"></h3>
                <div class="vyasa-alert-message" id="vyasaAlertMessage"></div>
                <div class="vyasa-alert-actions">
                    <button type="button" class="vyasa-alert-btn vyasa-alert-btn-primary" id="vyasaAlertOkBtn">OK</button>
                </div>
            </div>
        `;

        document.body.appendChild(alertOverlay);

        const okBtn = alertOverlay.querySelector('#vyasaAlertOkBtn');
        okBtn.addEventListener('click', closeAlert);

        // Close on clicking backdrop
        alertOverlay.addEventListener('click', function (e) {
            if (e.target === alertOverlay) {
                closeAlert();
            }
        });

        // Close on Escape or Enter
        document.addEventListener('keydown', function (e) {
            if (!alertOverlay || !alertOverlay.classList.contains('active')) return;
            if (e.key === 'Escape' || e.key === 'Enter') {
                e.preventDefault();
                closeAlert();
            }
        });
    }

    function closeAlert() {
        if (!alertOverlay) return;
        alertOverlay.classList.remove('active');
        document.body.style.overflow = '';
        if (typeof alertResolve === 'function') {
            const res = alertResolve;
            alertResolve = null;
            res(true);
        }
    }

    window.vyasaAlert = function (messageOrOptions, type, title) {
        ensureAlertDom();

        let message = '';
        let alertType = 'info';
        let alertTitle = '';
        let btnText = 'OK';

        if (typeof messageOrOptions === 'object' && messageOrOptions !== null) {
            message = messageOrOptions.message || '';
            alertType = messageOrOptions.type || detectType(message);
            alertTitle = messageOrOptions.title || getDefaultTitle(alertType);
            btnText = messageOrOptions.btnText || 'OK';
        } else {
            message = String(messageOrOptions || '');
            alertType = type || detectType(message);
            alertTitle = title || getDefaultTitle(alertType);
        }

        const modal = alertOverlay.querySelector('.vyasa-alert-modal');
        modal.className = 'vyasa-alert-modal type-' + alertType;

        const iconEl = alertOverlay.querySelector('#vyasaAlertIcon');
        const titleEl = alertOverlay.querySelector('#vyasaAlertTitle');
        const msgEl = alertOverlay.querySelector('#vyasaAlertMessage');
        const btnEl = alertOverlay.querySelector('#vyasaAlertOkBtn');

        iconEl.innerHTML = getIconHtml(alertType);
        titleEl.textContent = alertTitle;
        msgEl.innerHTML = message;
        btnEl.textContent = btnText;

        document.body.style.overflow = 'hidden';
        alertOverlay.classList.add('active');

        setTimeout(function () {
            btnEl.focus();
        }, 100);

        return new Promise(function (resolve) {
            alertResolve = resolve;
        });
    };

    // ==========================================
    // 2. FLOATING TOAST NOTIFICATION
    // ==========================================
    let toastContainer = null;

    function ensureToastContainer() {
        if (toastContainer) return;
        toastContainer = document.createElement('div');
        toastContainer.className = 'vyasa-toast-container';
        document.body.appendChild(toastContainer);
    }

    window.vyasaToast = function (messageOrOptions, type, duration) {
        ensureToastContainer();

        let message = '';
        let toastType = 'info';
        let toastTitle = '';
        let toastDuration = 4500;

        if (typeof messageOrOptions === 'object' && messageOrOptions !== null) {
            message = messageOrOptions.message || '';
            toastType = messageOrOptions.type || detectType(message);
            toastTitle = messageOrOptions.title || getDefaultTitle(toastType);
            toastDuration = messageOrOptions.duration || 4500;
        } else {
            message = String(messageOrOptions || '');
            toastType = type || detectType(message);
            toastTitle = getDefaultTitle(toastType);
            toastDuration = duration || 4500;
        }

        const toast = document.createElement('div');
        toast.className = 'vyasa-toast type-' + toastType;
        toast.innerHTML = `
            <div class="vyasa-toast-icon">${getIconHtml(toastType)}</div>
            <div class="vyasa-toast-content">
                <div class="vyasa-toast-title">${toastTitle}</div>
                <div class="vyasa-toast-message">${message}</div>
            </div>
            <button type="button" class="vyasa-toast-close" aria-label="Close">&times;</button>
            <div class="vyasa-toast-progress">
                <div class="vyasa-toast-progress-bar" style="transition: transform ${toastDuration}ms linear; transform: scaleX(1);"></div>
            </div>
        `;

        toastContainer.appendChild(toast);

        // Slide in
        requestAnimationFrame(function () {
            toast.classList.add('show');
            const pBar = toast.querySelector('.vyasa-toast-progress-bar');
            if (pBar) {
                requestAnimationFrame(function () {
                    pBar.style.transform = 'scaleX(0)';
                });
            }
        });

        let timer = setTimeout(dismissToast, toastDuration);

        function dismissToast() {
            toast.classList.remove('show');
            setTimeout(function () {
                if (toast.parentElement) {
                    toast.parentElement.removeChild(toast);
                }
            }, 300);
        }

        const closeBtn = toast.querySelector('.vyasa-toast-close');
        closeBtn.addEventListener('click', function () {
            clearTimeout(timer);
            dismissToast();
        });

        toast.addEventListener('mouseenter', function () {
            clearTimeout(timer);
        });

        toast.addEventListener('mouseleave', function () {
            timer = setTimeout(dismissToast, 2000);
        });
    };

    // ==========================================
    // 3. OVERRIDE NATIVE ALERT GLOBALLY
    // ==========================================
    if (!window.nativeAlert) {
        window.nativeAlert = window.alert;
    }
    window.alert = function (msg) {
        return window.vyasaAlert(msg);
    };

})(window, document);

