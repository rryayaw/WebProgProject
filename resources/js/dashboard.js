// Draws the dashboard charts. The data comes from DashboardController,
// printed into the page by dashboard.blade.php as window.dashboardCharts.
import {
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    DoughnutController,
    Legend,
    LinearScale,
    Tooltip,
} from 'chart.js';

// Register only what we use, which keeps the bundle smaller than 'chart.js/auto'.
Chart.register(ArcElement, BarController, BarElement, CategoryScale, DoughnutController, Legend, LinearScale, Tooltip);

// Bootstrap 5 colours, so the charts match the rest of the site.
const COLORS = {
    blue: '#0d6efd',
    green: '#198754',
    cyan: '#0dcaf0',
    red: '#dc3545',
    gray: '#adb5bd',
    purple: '#6f42c1',
};

// Same order as UserGame::STATUSES: wishlist, playing, finished, dropped.
const STATUS_COLORS = [COLORS.gray, COLORS.blue, COLORS.green, COLORS.red];

const charts = window.dashboardCharts;

// Whole numbers only on count axes.
const countAxis = { beginAtZero: true, ticks: { precision: 0 } };

new Chart(document.getElementById('status-chart'), {
    type: 'doughnut',
    data: {
        labels: charts.status.labels,
        datasets: [{ data: charts.status.data, backgroundColor: STATUS_COLORS, borderWidth: 2 }],
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
    },
});

new Chart(document.getElementById('finished-chart'), {
    type: 'bar',
    data: {
        labels: charts.finished.labels,
        datasets: [{ label: 'Games finished', data: charts.finished.data, backgroundColor: COLORS.green, borderRadius: 4 }],
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: countAxis },
    },
});

new Chart(document.getElementById('genres-chart'), {
    type: 'bar',
    data: {
        labels: charts.genres.labels,
        datasets: [{ label: 'Games', data: charts.genres.data, backgroundColor: COLORS.purple, borderRadius: 4 }],
    },
    options: {
        indexAxis: 'y', // horizontal bars
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: countAxis },
    },
});
