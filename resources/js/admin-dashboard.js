import {
    ArcElement, BarController, BarElement, CategoryScale, Chart, DoughnutController, Filler,
    LineController, LineElement, LinearScale, PointElement, Tooltip,
} from 'chart.js';

Chart.register(ArcElement, BarController, BarElement, CategoryScale, DoughnutController, Filler,
    LineController, LineElement, LinearScale, PointElement, Tooltip);
Chart.defaults.font.family = 'Plus Jakarta Sans, sans-serif';

function color(chart, name) {
    return getComputedStyle(chart.canvas).getPropertyValue(`--admin-${name}`).trim();
}

const dashboardStyle = {
    id: 'dashboardStyle',
    beforeInit(chart) {
        const options = chart.config.options;
        const dataset = chart.data.datasets[0];
        const plot = chart.canvas.closest('[data-chart]').dataset.chart;

        if (plot === 'status') {
            dataset.backgroundColor = ['live', 'waiting', 'revision', 'draft'].map(name => color(chart, name));
            dataset.borderColor = () => color(chart, 'surface');
            return;
        }

        const horizontal = plot === 'districts';
        const labels = {
            grid: { display: false },
            border: { display: false },
            ticks: { color: () => color(chart, 'muted'), autoSkip: false, maxRotation: 0, padding: 8 },
        };
        const values = {
            beginAtZero: true,
            suggestedMax: Math.max(1, ...dataset.data) * 1.12,
            display: !horizontal,
            grid: { color: () => color(chart, 'border') },
            border: { display: false, dash: [4, 4] },
            ticks: { color: () => color(chart, 'muted'), precision: 0, maxTicksLimit: 5 },
        };
        options.scales = horizontal ? { x: values, y: labels } : { x: labels, y: values };
        options.layout = { padding: horizontal ? { right: 36 } : { top: 10, right: 8 } };
        if (plot === 'trend') {
            dataset.borderColor = () => color(chart, 'accent');
            dataset.pointBackgroundColor = () => color(chart, 'surface');
            dataset.backgroundColor = () => color(chart, 'area');
        } else {
            dataset.backgroundColor = horizontal ? '#b18b6c' : ['#765346', '#b77b4d', '#cba582', '#a69380'];
        }
    },
    beforeUpdate(chart) {
        if (chart.config.type === 'doughnut') {
            chart.data.datasets[0].backgroundColor = ['live', 'waiting', 'revision', 'draft'].map(name => color(chart, name));
        }
    },
    beforeDatasetsDraw(chart) {
        if (chart.options.indexAxis !== 'y') return;
        const { ctx, chartArea } = chart;
        ctx.save();
        ctx.fillStyle = color(chart, 'subtle');
        for (const bar of chart.getDatasetMeta(0).data) {
            ctx.beginPath();
            ctx.roundRect(chartArea.left, bar.y - bar.height / 2, chartArea.width, bar.height, 4);
            ctx.fill();
        }
        ctx.restore();
    },
    afterDatasetsDraw(chart) {
        if (chart.config.type !== 'bar') return;
        const horizontal = chart.options.indexAxis === 'y';
        const { ctx, chartArea } = chart;
        ctx.save();
        ctx.fillStyle = color(chart, 'text');
        ctx.font = '600 12px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = horizontal ? 'right' : 'center';
        ctx.textBaseline = horizontal ? 'middle' : 'bottom';
        chart.getDatasetMeta(0).data.forEach((bar, index) => {
            const value = chart.data.datasets[0].data[index];
            ctx.fillText(value.toLocaleString('id-ID'), horizontal ? chart.width - 5 : bar.x, horizontal ? bar.y : Math.max(chartArea.top, bar.y - 4));
        });
        ctx.restore();
    },
};

// Keep Chart.js configuration mutations out of maryUI's entangled Livewire state.
window.Chart = class extends Chart {
    constructor(canvas, settings) {
        const config = JSON.parse(JSON.stringify(settings));
        config.plugins = [dashboardStyle];
        super(canvas, config);
    }
};

function registerAdminCharts() {
    Alpine.data('adminChart', () => {
        let observer;
        let canvas;
        return {
            init() {
                canvas = this.$el.querySelector('canvas');
                observer = new MutationObserver(() => Chart.getChart(canvas)?.update('none'));
                observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
            },
            destroy() {
                observer.disconnect();
                Chart.getChart(canvas)?.destroy();
            },
        };
    });
}

if (window.Alpine) {
    registerAdminCharts();
} else {
    document.addEventListener('alpine:init', registerAdminCharts, { once: true });
}
