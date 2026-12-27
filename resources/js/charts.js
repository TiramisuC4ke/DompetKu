import {
    ArcElement, BarController, BarElement, CategoryScale, Chart, DoughnutController, LinearScale, Tooltip,
} from 'chart.js';

Chart.register(ArcElement, BarController, BarElement, CategoryScale, DoughnutController, LinearScale, Tooltip);

const rupiah = (value) => 'Rp' + new Intl.NumberFormat('id-ID').format(value);
const short = (value) => {
    if (value >= 1e6) return `${(value / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`;
    if (value >= 1e3) return `${Math.round(value / 1e3)} rb`;
    return String(value);
};

const css = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
// Warna dikirim sebagai "var(--cat-...)" supaya mengikuti mode terang dan gelap.
const color = (value) => css(value.slice(4, -1));

const tooltip = { padding: 10, cornerRadius: 8, boxPadding: 5, usePointStyle: true,
    titleFont: { family: 'Poppins', weight: '600' }, bodyFont: { family: 'Poppins' },
};

const doughnut = ({ labels, values, colors }) => ({
    type: 'doughnut',
    data: {
        labels,
        datasets: [{ data: values, backgroundColor: colors.map(color), borderColor: css('--color-surface'), borderWidth: 2, hoverOffset: 4 }],
    },
    options: {
        cutout: '68%',
        layout: { padding: 4 },
        plugins: {
            tooltip: {
                ...tooltip,
                callbacks: {
                    label: ({ raw, dataset }) => {
                        const total = dataset.data.reduce((a, b) => a + b, 0);
                        return ` ${rupiah(raw)} (${Math.round((raw / total) * 100)}%)`;
                    },
                },
            },
        },
    },
});

const bars = ({ labels, series, money }) => ({
    type: 'bar',
    data: {
        labels,
        datasets: series.map(({ name, values, color: fill }) => ({
            label: name, data: values, backgroundColor: color(fill), maxBarThickness: 24,
            borderRadius: { topLeft: 4, topRight: 4 }, categoryPercentage: 0.6, barPercentage: 0.92,
        })),
    },
    options: {
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            tooltip: {
                ...tooltip,
                callbacks: { label: ({ dataset, raw }) => ` ${dataset.label}: ${money ? rupiah(raw) : raw}` },
            },
        },
        scales: {
            x: { grid: { display: false }, border: { color: css('--color-brand-200') } },
            y: {
                beginAtZero: true, border: { display: false }, grid: { color: css('--color-brand-50') },
                ticks: { maxTicksLimit: 5, precision: 0, callback: (v) => (money ? short(v) : v) },
            },
        },
    },
});

export async function drawAll() {
    Chart.defaults.font.family = 'Poppins';
    Chart.defaults.font.size = 12;
    // Tanpa animasi, supaya grafik tidak terlihat memuat ulang setiap kali halaman dibuka.
    Chart.defaults.animation = false;
    await document.fonts?.ready;

    const draw = () => {
        Chart.defaults.color = css('--color-muted');
        tooltip.backgroundColor = css('--color-toast');
        document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
            const build = canvas.dataset.chart === 'doughnut' ? doughnut : bars;
            const config = build(JSON.parse(canvas.dataset.values));
            const chart = Chart.getChart(canvas);

            if (!chart) {
                new Chart(canvas, config);
                return;
            }

            // Saat mode berganti cukup warnanya yang berubah, tanpa mengulang animasi grafik.
            chart.data = config.data;
            chart.options = config.options;
            chart.update('none');
        });
    };

    draw();
    window.addEventListener('theme-changed', draw);
}
