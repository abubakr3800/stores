// @ts-nocheck
// ============================================================
//  js/settings.js — Settings page wired to DB
// ============================================================
'use strict';

async function loadSettings() {
    try {
        const res  = await axios.get('api/settings/index.php');
        const data = res.data.data || {};

        const set = (id, val) => { const el = document.getElementById(id); if (el && val !== undefined) el.value = val; };

        set('setStoreName',    data.store_name);
        set('setStorePhone',   data.store_phone);
        set('setStoreEmail',   data.store_email);
        set('setStoreAddress', data.store_address);
        set('setCurrency',     data.currency_symbol);
        set('setTax',          data.tax_rate_default);
        set('setInvPrefix',    data.invoice_prefix);
        set('setFooter',       data.receipt_footer);

        // Also cache in localStorage as fallback for export pages
        localStorage.setItem('storeSettings', JSON.stringify(data));

    } catch (err) {
        console.error('Load settings error:', err);
        // Fallback to localStorage cache
        try {
            const cached = JSON.parse(localStorage.getItem('storeSettings') || '{}');
            const set = (id, val) => { const el = document.getElementById(id); if (el && val) el.value = val; };
            set('setStoreName',    cached.store_name);
            set('setStorePhone',   cached.store_phone);
            set('setStoreEmail',   cached.store_email);
            set('setStoreAddress', cached.store_address);
            set('setCurrency',     cached.currency_symbol);
            set('setTax',          cached.tax_rate_default);
            set('setInvPrefix',    cached.invoice_prefix);
            set('setFooter',       cached.receipt_footer);
        } catch (e) {}
    }
}

async function saveSettings() {
    const payload = {
        store_name:      document.getElementById('setStoreName')?.value.trim()    || '',
        store_phone:     document.getElementById('setStorePhone')?.value.trim()   || '',
        store_email:     document.getElementById('setStoreEmail')?.value.trim()   || '',
        store_address:   document.getElementById('setStoreAddress')?.value.trim() || '',
        currency_symbol: document.getElementById('setCurrency')?.value.trim()     || '$',
        tax_rate_default:document.getElementById('setTax')?.value                 || '14',
        invoice_prefix:  document.getElementById('setInvPrefix')?.value.trim()   || 'INV-',
        receipt_footer:  document.getElementById('setFooter')?.value.trim()       || '',
    };

    // Validate
    const taxRate = parseFloat(payload.tax_rate_default);
    if (isNaN(taxRate) || taxRate < 0 || taxRate > 100) {
        toast('Tax rate must be between 0 and 100', 'error'); return;
    }

    try {
        await axios.post('api/settings/index.php', payload);
        // Update localStorage cache too
        localStorage.setItem('storeSettings', JSON.stringify(payload));
        toast('Settings saved successfully!', 'success');
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to save settings', 'error');
    }
}

// ── Language switcher ────────────────────────────────────────
async function switchLanguage(lang) {
    const labels = { en: 'English', ar: 'Arabic / العربية' };
    if (!confirm('Switch to ' + (labels[lang] || lang) + '? The page will reload.')) return;
    try {
        await axios.post('api/settings/index.php', { language: lang });
        toast('Switching to ' + (labels[lang] || lang) + '...', 'info');
        setTimeout(() => window.location.reload(), 800);
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to switch language', 'error');
    }
}

document.addEventListener('DOMContentLoaded', loadSettings);