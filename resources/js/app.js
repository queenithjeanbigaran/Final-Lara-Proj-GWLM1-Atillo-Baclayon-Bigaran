import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const root = document.documentElement;
const themePreference = window.matchMedia('(prefers-color-scheme: dark)');
const readSavedTheme = () => {
    try {
        const saved = localStorage.getItem('shelfwise-theme');
        return saved === 'light' || saved === 'dark' ? saved : null;
    } catch {
        return null;
    }
};

const setTheme = (theme, save = false) => {
    root.dataset.theme = theme;
    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.setAttribute('aria-checked', String(theme === 'dark'));
    });

    if (save) {
        try {
            localStorage.setItem('shelfwise-theme', theme);
        } catch {
            // The selected theme still applies for this page when storage is unavailable.
        }
    }

    window.dispatchEvent(new Event('shelfwise:theme-change'));
};

setTheme(root.dataset.theme || (themePreference.matches ? 'dark' : 'light'));
themePreference.addEventListener('change', (event) => {
    if (!readSavedTheme()) setTheme(event.matches ? 'dark' : 'light');
});

document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
    toggle.addEventListener('click', () => {
        setTheme(root.dataset.theme === 'dark' ? 'light' : 'dark', true);
    });
});

const sidebar = document.querySelector('[data-sidebar]');
const backdrop = document.querySelector('[data-nav-close]');
const mainContent = document.querySelector('.main-content');
let navigationTrigger;

const setNavigationOpen = (open, trigger = navigationTrigger) => {
    if (!sidebar || !backdrop || !mainContent) return;

    if (open) navigationTrigger = trigger;
    sidebar.classList.toggle('is-open', open);
    backdrop.hidden = !open;
    mainContent.inert = open;
    document.body.classList.toggle('navigation-open', open);

    document.querySelectorAll('[data-nav-toggle]').forEach((button) => {
        button.setAttribute('aria-expanded', String(open));
        button.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    });

    if (open) {
        sidebar.setAttribute('role', 'dialog');
        sidebar.setAttribute('aria-modal', 'true');
        sidebar.querySelector('.nav-link')?.focus();
    } else {
        sidebar.removeAttribute('role');
        sidebar.removeAttribute('aria-modal');
        navigationTrigger?.focus();
    }
};

document.querySelectorAll('[data-nav-toggle]').forEach((button) => {
    button.addEventListener('click', () => setNavigationOpen(!sidebar?.classList.contains('is-open'), button));
});
backdrop?.addEventListener('click', () => setNavigationOpen(false));
window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && sidebar?.classList.contains('is-open')) setNavigationOpen(false);
});
sidebar?.addEventListener('keydown', (event) => {
    if (event.key !== 'Tab' || !sidebar.classList.contains('is-open')) return;

    const focusable = [...sidebar.querySelectorAll('a[href], button:not([disabled])')];
    const first = focusable[0];
    const last = focusable.at(-1);

    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last?.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first?.focus();
    }
});

const borrowingChart = document.querySelector('[data-borrowing-chart]');

if (borrowingChart) {
    const chartData = JSON.parse(borrowingChart.dataset.borrowingChart);

    import('chart.js/auto').then(({ default: Chart }) => {
        const chart = new Chart(borrowingChart, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Borrowings',
                    data: chartData.values,
                    backgroundColor: '#0f3d3a',
                    hoverBackgroundColor: '#f4b13b',
                    borderRadius: 7,
                    maxBarThickness: 32,
                }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: '#6d7b76', font: { family: 'system-ui' } },
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#e8dfd1' },
                        ticks: { precision: 0, color: '#6d7b76', font: { family: 'system-ui' } },
                    },
                },
            },
        });

        const updateChartTheme = () => {
            const styles = getComputedStyle(root);
            chart.data.datasets[0].backgroundColor = styles.getPropertyValue('--chart-bar').trim();
            chart.data.datasets[0].hoverBackgroundColor = styles.getPropertyValue('--chart-hover').trim();
            chart.options.scales.x.ticks.color = styles.getPropertyValue('--muted').trim();
            chart.options.scales.y.ticks.color = styles.getPropertyValue('--muted').trim();
            chart.options.scales.y.grid.color = styles.getPropertyValue('--chart-grid').trim();
            chart.update('none');
        };

        updateChartTheme();
        window.addEventListener('shelfwise:theme-change', updateChartTheme);
    });
}
