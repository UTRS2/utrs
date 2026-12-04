import Chart from 'chart.js/auto';

const canvas = document.getElementById('stats-chart');
const chartData = JSON.parse(canvas.dataset.chart);
const isColumnChart = chartData.type === 'ColumnChart';

new Chart(canvas, {
    type: 'bar',
    data: {
        labels: chartData.rows.map(row => row[0]),
        datasets: [{
            label: chartData.columns[1][1],
            data: chartData.rows.map(row => row[1]),
            backgroundColor: chartData.options.colors[0],
            maxBarThickness: 30,
        }],
    },
    options: {
        indexAxis: isColumnChart ? 'x' : 'y',
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            title: { display: true, text: chartData.options.title },
        },
        scales: {
            [isColumnChart ? 'y' : 'x']: { beginAtZero: true, ticks: { precision: 0 } },
        },
    },
});
