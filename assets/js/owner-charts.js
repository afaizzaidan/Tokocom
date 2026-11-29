const report = JSON.parse(document.getElementById('chartData').textContent);
const money = new Intl.NumberFormat('id-ID', {style: 'currency', currency: 'IDR', maximumFractionDigits: 0});
const compactMoney = new Intl.NumberFormat('id-ID', {notation: 'compact', maximumFractionDigits: 1});

function renderChart(id, options) {
    const canvas = document.getElementById(id);
    if (!canvas || typeof Chart === 'undefined') return;

    canvas.hidden = false;
    canvas.parentElement.classList.add('chart-ready');
    new Chart(canvas, options);
}

if (typeof Chart !== 'undefined') {
    Chart.defaults.color = '#b5c3d6';
    Chart.defaults.font.family = 'system-ui, sans-serif';
    const animation = !matchMedia('(prefers-reduced-motion: reduce)').matches;

    renderChart('barChart', {
        type: 'bar',
        data: {
            labels: report.days,
            datasets: [{data: report.totals, backgroundColor: '#36a2eb', borderRadius: 2, maxBarThickness: 32}]
        },
        options: {
            animation,
            maintainAspectRatio: false,
            plugins: {
                legend: {display: false},
                tooltip: {callbacks: {label: item => money.format(item.parsed.y)}}
            },
            scales: {
                x: {grid: {display: false}, ticks: {maxTicksLimit: 6, maxRotation: 0}},
                y: {
                    beginAtZero: true,
                    grid: {color: '#ffffff24'},
                    ticks: {callback: value => 'Rp ' + compactMoney.format(value)}
                }
            }
        }
    });

    renderChart('pieChart', {
        type: 'pie',
        data: {
            labels: report.products,
            datasets: [{data: report.quantities, borderColor: '#0b1220'}]
        },
        options: { animation, maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}} }
    });
}
