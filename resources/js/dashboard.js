// Draws the dashboard charts. The data comes from DashboardController,
// printed into the page by dashboard.blade.php as window.dashboardCharts.
// Colours and fonts are read from the theme's CSS custom properties
// (resources/css/tokens.css), so the status colours here are exactly the
// ones used by chips and tabs everywhere else.
import {
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    DoughnutController,
    LinearScale,
    Tooltip,
} from 'chart.js';

// Register only what we use, which keeps the bundle smaller than 'chart.js/auto'.
Chart.register(ArcElement, BarController, BarElement, CategoryScale, DoughnutController, LinearScale, Tooltip);

const css = getComputedStyle(document.documentElement);
const token = (name) => css.getPropertyValue(name).trim();

const theme = {
    text: token('--gt-text'),
    muted: token('--gt-text-muted'),
    subtle: token('--gt-text-subtle'),
    grid: token('--gt-border'),
    surface: token('--gt-surface-1'),
    surface2: token('--gt-surface-2'),
    accent: token('--gt-accent'),
    finished: token('--gt-status-finished'),
    sans: token('--gt-font-sans'),
};

// Same order as UserGame::STATUSES: wishlist, playing, finished, dropped.
const STATUS_COLORS = ['wishlist', 'playing', 'finished', 'dropped'].map((s) => token(`--gt-status-${s}`));

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

Chart.defaults.font.family = theme.sans;
Chart.defaults.font.size = 12;
Chart.defaults.color = theme.subtle;
Chart.defaults.borderColor = theme.grid;
Chart.defaults.animation = reduceMotion ? false : { duration: 700, easing: 'easeOutQuart' };
Chart.defaults.maintainAspectRatio = false;

Object.assign(Chart.defaults.plugins.tooltip, {
    backgroundColor: theme.surface2,
    titleColor: theme.text,
    bodyColor: theme.muted,
    borderColor: theme.grid,
    borderWidth: 1,
    padding: 10,
    cornerRadius: 8,
    displayColors: false,
    titleFont: { weight: '600' },
});

const charts = window.dashboardCharts;

// Whole numbers only on count axes; no axis line, faint grid.
const countAxis = {
    beginAtZero: true,
    ticks: { precision: 0, padding: 8 },
    grid: { color: theme.grid, drawTicks: false },
    border: { display: false },
};
const categoryAxis = {
    grid: { display: false },
    border: { display: false },
    ticks: { padding: 6, maxRotation: 0, autoSkipPadding: 10 },
};

new Chart(document.getElementById('status-chart'), {
    type: 'doughnut',
    data: {
        labels: charts.status.labels,
        datasets: [{
            data: charts.status.data,
            backgroundColor: STATUS_COLORS,
            borderColor: theme.surface,
            borderWidth: 3,
            hoverOffset: 6,
        }],
    },
    options: {
        cutout: '72%',
        plugins: {
            legend: { display: false }, // The page has its own legend, in the same colours.
            tooltip: { callbacks: { label: (ctx) => ` ${ctx.parsed} ${ctx.parsed === 1 ? 'game' : 'games'}` } },
        },
    },
});

new Chart(document.getElementById('finished-chart'), {
    type: 'bar',
    data: {
        // "Dec 2026" -> "Dec" on the axis; the tooltip keeps the year.
        labels: charts.finished.labels,
        datasets: [{
            label: 'Games finished',
            data: charts.finished.data,
            backgroundColor: theme.finished,
            hoverBackgroundColor: theme.finished,
            borderRadius: 4,
            maxBarThickness: 36,
        }],
    },
    options: {
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (ctx) => `${ctx.parsed.y} finished` } },
        },
        scales: {
            x: { ...categoryAxis, ticks: { ...categoryAxis.ticks, callback(value) { return this.getLabelForValue(value).split(' ')[0]; } } },
            y: countAxis,
        },
    },
});

const genresCanvas = document.getElementById('genres-chart');
if (genresCanvas) {
    new Chart(genresCanvas, {
        type: 'bar',
        data: {
            labels: charts.genres.labels,
            datasets: [{
                label: 'Games',
                data: charts.genres.data,
                backgroundColor: theme.accent,
                borderRadius: 4,
                barThickness: 22,
            }],
        },
        options: {
            indexAxis: 'y', // horizontal bars
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (ctx) => `${ctx.parsed.x} ${ctx.parsed.x === 1 ? 'game' : 'games'}` } },
            },
            scales: {
                x: countAxis,
                y: { ...categoryAxis, ticks: { ...categoryAxis.ticks, color: theme.muted, font: { size: 13, weight: '500' } } },
            },
        },
    });
}
