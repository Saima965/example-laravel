

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('eventCarousel', () => ({
	canScrollPrevious: false,
	canScrollNext: false,

	init() {
		this.$nextTick(() => this.updateScrollState());
		window.addEventListener('resize', () => this.updateScrollState(), { passive: true });
	},

	updateScrollState() {
		const track = this.$refs.track;

		if (!track) {
			return;
		}

		this.canScrollPrevious = track.scrollLeft > 2;
		this.canScrollNext = track.children.length > 1 && track.scrollLeft + track.clientWidth < track.scrollWidth - 2;
	},

	scroll(direction) {
		const track = this.$refs.track;

		if (track) {
			track.scrollBy({
				left: direction === 'next' ? track.clientWidth * 0.85 : -track.clientWidth * 0.85,
				behavior: 'smooth',
			});
		}
	},
}));

Alpine.start();

const dashboardCharts = document.querySelector('[data-dashboard-charts]');

if (dashboardCharts) {
	import('chart.js/auto').then(({ default: Chart }) => {
		const eventCanvas = document.getElementById('event-creation-chart');
		const statusCanvas = document.getElementById('organization-status-chart');
		const monthLabels = JSON.parse(dashboardCharts.dataset.monthLabels ?? '[]');
		const monthValues = JSON.parse(dashboardCharts.dataset.monthValues ?? '[]');
		const statusLabels = JSON.parse(dashboardCharts.dataset.statusLabels ?? '[]');
		const statusValues = JSON.parse(dashboardCharts.dataset.statusValues ?? '[]');

		if (eventCanvas) {
			new Chart(eventCanvas, {
				type: 'line',
				data: {
					labels: monthLabels,
					datasets: [{
						label: 'Events created',
						data: monthValues,
						borderColor: '#4f46e5',
						backgroundColor: 'rgba(79, 70, 229, 0.10)',
						pointBackgroundColor: '#4f46e5',
						pointBorderColor: '#ffffff',
						pointBorderWidth: 2,
						pointRadius: 4,
						pointHoverRadius: 6,
						fill: true,
						tension: 0.32,
					}],
				},
				options: {
					maintainAspectRatio: false,
					responsive: true,
					interaction: { intersect: false, mode: 'index' },
					plugins: {
						legend: { display: false },
						tooltip: { displayColors: false },
					},
					scales: {
						x: { grid: { display: false }, border: { display: false } },
						y: {
							beginAtZero: true,
							ticks: { precision: 0, stepSize: 1 },
							grid: { color: '#eef2f7' },
							border: { display: false },
						},
					},
				},
			});
		}

		if (statusCanvas) {
			const statusColors = ['#4f46e5', '#0f766e', '#0284c7', '#d97706', '#e11d48', '#64748b'];

			new Chart(statusCanvas, {
				type: 'doughnut',
				data: {
					labels: statusLabels,
					datasets: [{
						label: 'Organizations',
						data: statusValues,
						backgroundColor: statusLabels.map((_, index) => statusColors[index % statusColors.length]),
						borderColor: '#ffffff',
						borderWidth: 3,
						hoverOffset: 5,
					}],
				},
				options: {
					maintainAspectRatio: false,
					responsive: true,
					cutout: '68%',
					plugins: {
						legend: {
							position: 'bottom',
							labels: { usePointStyle: true, pointStyle: 'circle', padding: 18 },
						},
						tooltip: { callbacks: { label: (context) => ` ${context.label}: ${context.raw}` } },
					},
				},
			});
		}
	}).catch((error) => console.error('Dashboard charts could not be loaded.', error));
}
