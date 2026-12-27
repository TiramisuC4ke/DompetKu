import Alpine from 'alpinejs';

const formatNumber = (value) => {
    const digits = String(value).replace(/\D/g, '').replace(/^0+(?=\d)/, '').slice(0, 10);
    return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
};

const toNumber = (value) => Number(String(value).replace(/\D/g, '')) || 0;

// Titik ribuan muncul saat mengetik nominal.
document.addEventListener('input', (event) => {
    if (event.target.matches('[data-money]')) {
        event.target.value = formatNumber(event.target.value);
    }
});

// Mode terang/gelap. Fungsi dasarnya ada di partials/head agar aktif sebelum halaman digambar.
const root = document.documentElement;
const systemDark = matchMedia('(prefers-color-scheme: dark)');
let switching = 0;

/** Ganti mode dengan transisi memudar. */
window.theme.change = (choice) => {
    const next = choice === 'dark' || (choice === 'system' && systemDark.matches) ? 'dark' : 'light';

    if (next === root.dataset.theme || matchMedia('(prefers-reduced-motion: reduce)').matches) {
        window.theme.set(choice);
        return;
    }

    const id = ++switching;
    const finish = () => id === switching && root.classList.remove('theme-switching', 'theme-fade');

    // Browser lama tanpa View Transitions: warna memudar lewat CSS biasa.
    if (!document.startViewTransition) {
        root.classList.add('theme-fade');
        window.theme.set(choice);
        setTimeout(finish, 350);
        return;
    }

    root.classList.add('theme-switching');
    const transition = document.startViewTransition(() => window.theme.set(choice));
    transition.ready.catch(() => {}); // Dilewati bila tombol ditekan lagi; mode tetap berganti.
    transition.finished.finally(finish);
};

systemDark.addEventListener('change', () => {
    if (window.theme.get() === 'system') window.theme.change('system');
});
window.addEventListener('storage', (event) => {
    if (event.key === 'dompetku-theme') window.theme.change(window.theme.get());
});

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-theme-toggle]')) {
        window.theme.change(root.dataset.theme === 'dark' ? 'light' : 'dark');
        return;
    }
    const opener = event.target.closest('[data-open]');
    const dialog = opener && document.getElementById(opener.dataset.open);
    if (dialog) {
        event.preventDefault();
        dialog.showModal();
        return;
    }
    if (event.target.closest('[data-close]') || event.target.tagName === 'DIALOG') {
        event.target.closest('dialog')?.close();
    }
});

// Cegah transaksi tersimpan dua kali karena tombol ditekan berulang.
document.addEventListener('submit', (event) => {
    if (event.defaultPrevented || event.target.method === 'get' || event.target.method === 'dialog') return;
    setTimeout(() => event.target.querySelectorAll('button:not([type="button"])').forEach((b) => (b.disabled = true)));
});
window.addEventListener('pageshow', (event) => {
    if (event.persisted) document.querySelectorAll('form button:disabled').forEach((b) => (b.disabled = false));
});

Alpine.data('transactionForm', (type, amount) => ({
    type,
    amount: formatNumber(amount ?? ''),
    pick(value) {
        this.amount = formatNumber(value);
    },
}));

Alpine.data('budgetForm', (income) => ({
    income,
    total: 0,
    init() {
        this.sum();
    },
    sum() {
        this.total = [...this.$root.querySelectorAll('[data-limit]')].reduce((t, el) => t + toNumber(el.value), 0);
    },
    rupiah: (value) => (value < 0 ? '−' : '') + 'Rp' + formatNumber(Math.abs(value)),
}));

window.Alpine = Alpine;
Alpine.start();

document.querySelector('dialog[data-auto-open]')?.showModal();

if (document.querySelector('canvas[data-chart]')) {
    import('./charts').then(({ drawAll }) => drawAll());
}
