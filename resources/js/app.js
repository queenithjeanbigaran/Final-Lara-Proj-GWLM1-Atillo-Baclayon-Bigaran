import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const borrowingChart = document.querySelector('[data-borrowing-chart]');

if (borrowingChart) {
    const chartData = JSON.parse(borrowingChart.dataset.borrowingChart);

    import('chart.js/auto').then(({ default: Chart }) => {
        new Chart(borrowingChart, {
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
                        grid: { color: '#e9ede7' },
                        ticks: { precision: 0, color: '#6d7b76', font: { family: 'system-ui' } },
                    },
                },
            },
        });
    });
}
