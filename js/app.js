// ============================================================
//  js/app.js — StoreOS Core
//  Auth token comes from PHP session via window.__AUTH_TOKEN__
//  No more localStorage JWT guard — PHP handles that server-side
// ============================================================
'use strict';

// ── Shared chart constants ────────────────────────────────────
const CHART_COLORS = ['#00d4aa','#3b82f6','#f59e0b','#8b5cf6','#ef4444','#06b6d4'];

// ── Axios global defaults ─────────────────────────────────────
// Token injected by PHP in footer.php as window.__AUTH_TOKEN__
if (window.__AUTH_TOKEN__) {
    axios.defaults.headers.common['Authorization'] = 'Bearer ' + window.__AUTH_TOKEN__;
}
axios.defaults.headers.common['Content-Type'] = 'application/json';

// Intercept 401 — session expired, redirect to login
axios.interceptors.response.use(
    res => res,
    err => {
        if (err.response && err.response.status === 401) {
            window.location.href = '/login';
        }
        return Promise.reject(err);
    }
);

// ── Chart.js global defaults ──────────────────────────────────
if (typeof Chart !== 'undefined') {
    Chart.defaults.font.family = "'Outfit', sans-serif";
    Chart.defaults.color       = '#8892a4';
}

// ── Theme ─────────────────────────────────────────────────────
function applyThemeUI(theme) {
    const isDark = theme === 'dark';
    const ico    = document.getElementById('themeIco');
    const txt    = document.getElementById('themeTxt');
    if (ico) ico.className   = isDark ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
    if (txt) txt.textContent  = isDark ? 'Dark' : 'Light';
}

function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme') || 'dark';
    const next    = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    applyThemeUI(next);
    toast((next === 'dark' ? 'Dark' : 'Light') + ' mode enabled', 'info');
}

// ── Toast notifications ───────────────────────────────────────
function toast(msg, type = 'success') {
    const icons  = {
        success: 'bi-check-circle-fill',
        error:   'bi-x-circle-fill',
        info:    'bi-info-circle-fill',
        warning: 'bi-exclamation-triangle-fill'
    };
    const colors = {
        success: 'var(--acc)',
        error:   'var(--rd)',
        info:    'var(--bl)',
        warning: 'var(--am)'
    };
    const container = document.getElementById('toast-container');
    if (!container) return;

    const el = document.createElement('div');
    el.className = 'toast-item ' + type;
    el.innerHTML = `<i class="bi ${icons[type] || icons.info}" style="color:${colors[type]};font-size:15px;flex-shrink:0"></i><span>${msg}</span>`;
    container.appendChild(el);

    setTimeout(() => {
        el.style.opacity    = '0';
        el.style.transform  = 'translateX(16px)';
        el.style.transition = 'all .25s';
        setTimeout(() => el.remove(), 260);
    }, 3500);
}

// ── Modal helpers ─────────────────────────────────────────────
function openModal(id) {
    const el = document.getElementById(id);
    if (el) new bootstrap.Modal(el).show();
}
function closeModal(id) {
    const el = document.getElementById(id);
    if (el) bootstrap.Modal.getInstance(el)?.hide();
}

// ── Status pill ───────────────────────────────────────────────
function statusPill(s) {
    const map = {
        completed:  '<span class="pill pill-s">Completed</span>',
        refunded:   '<span class="pill pill-d">Refunded</span>',
        partial:    '<span class="pill pill-w">Partial</span>',
        received:   '<span class="pill pill-s">Received</span>',
        ordered:    '<span class="pill pill-i">Ordered</span>',
        draft:      '<span class="pill pill-m">Draft</span>',
        void:       '<span class="pill pill-m">Void</span>',
        cancelled:  '<span class="pill pill-d">Cancelled</span>',
        active:     '<span class="pill pill-s">Active</span>',
        inactive:   '<span class="pill pill-m">Inactive</span>',
    };
    return map[s] || `<span class="pill pill-m">${s}</span>`;
}

// ── Counter animation ─────────────────────────────────────────
function animateCounter(el, target, isCurrency) {
    const duration = 1100;
    const start    = performance.now();
    (function step(now) {
        const p   = Math.min((now - start) / duration, 1);
        const e   = 1 - Math.pow(1 - p, 3);
        const val = e * target;
        if (isCurrency) {
            el.textContent = val >= 1000
                ? '$' + (val / 1000).toFixed(1) + 'k'
                : '$' + val.toFixed(0);
        } else {
            el.textContent = Math.floor(val).toLocaleString();
        }
        if (p < 1) requestAnimationFrame(step);
    })(performance.now());
}

// ── Export helpers (use PHP session token from window.__AUTH_TOKEN__) ──
function exportUrl(path) {
    const token = window.__AUTH_TOKEN__ || '';
    const sep   = path.includes('?') ? '&' : '?';
    return path + sep + 'token=' + encodeURIComponent(token);
}

// ── Download invoice PDF ──────────────────────────────────────
function downloadInvoice(id, size) {
    size = size || 'A4';
    window.open(exportUrl('api/exports/invoice_pdf.php?id=' + id + '&size=' + size), '_blank');
}

// ── Print receipt ─────────────────────────────────────────────
function printInvoice(id, size) {
    size = size || '80mm';
    window.open(exportUrl('api/exports/receipt_print.php?id=' + id + '&size=' + size + '&auto=1'), '_blank');
}

// ── Logout ────────────────────────────────────────────────────
function logout() {
    window.location.href = '/logout';
}

// ── Base URL helper (set by PHP in footer.php) ────────────────
function baseUrl(path) {
    const base = (window.__BASE_URL__ || '').replace(/\/$/, '');
    return base + '/' + path.replace(/^\//, '');
}

// Override exportUrl to use base URL
function exportUrl(path) {
    const token = window.__AUTH_TOKEN__ || '';
    const sep   = path.includes('?') ? '&' : '?';
    return baseUrl(path) + sep + 'token=' + encodeURIComponent(token);
}

// Override logout to use base URL
function logout() {
    window.location.href = baseUrl('logout');
}
