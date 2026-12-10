<div class="card patient-structure" wire:key="patients-by-category">
    <div class="card-body">
        @if($isLoading)
            <div class="loading-skeleton">
                <div class="skeleton-title mb-3"></div>
                <div class="skeleton-chart"></div>
            </div>
        @else
            <h5 class="text-base">Pacientes por categoría</h5>
            <div id="donut-patients-by-category"></div>
        @endif
    </div>

    <style>
        .loading-skeleton {
            animation: pulse 1.5s ease-in-out infinite;
        }

        .skeleton-title {
            height: 20px;
            background: #e9ecef;
            border-radius: 4px;
            width: 80%;
        }

        .skeleton-chart {
            height: 290px;
            background: #e9ecef;
            border-radius: 50%;
            width: 290px;
            margin: 0 auto;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
    </style>

    <script>
        document.addEventListener('livewire:initialized', () => {
            let categoryChart = null;

            Livewire.on('loadCategoryGraph', (data) => {
                const payload = data[0] || {};
                const labels = payload.labels || [];
                const counts = (payload.counts || []).map(Number);
                const colors = payload.colors || [];

                setTimeout(() => {
                    const element = document.querySelector('#donut-patients-by-category');
                    if (!element || typeof ApexCharts === 'undefined') {
                        return;
                    }

                    if (categoryChart) {
                        categoryChart.destroy();
                        categoryChart = null;
                    }
                    element.innerHTML = '';

                    const total = counts.reduce((sum, value) => sum + value, 0);
                    if (total === 0) {
                        element.innerHTML = '<p class="text-muted text-center mb-0">Sin pacientes clasificados todavía.</p>';
                        return;
                    }

                    categoryChart = new ApexCharts(element, {
                        chart: { height: 290, type: 'donut', toolbar: { show: false } },
                        plotOptions: { pie: { donut: { size: '65%' } } },
                        dataLabels: { enabled: false },
                        series: counts,
                        labels: labels,
                        colors: colors,
                        legend: { position: 'bottom' },
                        tooltip: {
                            y: { formatter: (value) => value + ' paciente(s)' },
                        },
                    });
                    categoryChart.render();
                }, 300);
            });
        });
    </script>
</div>
