<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Weather Forecast</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/weather.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
</head>

<body>
    <main class="app app-stack">
        <section class="hero">
            <div class="badge">5-Day Forecast</div>
            <h1>Plan ahead with confidence.</h1>
            <p>
                See min/max temperatures, conditions, and humidity for the days ahead.
                Powered by OpenWeather.
            </p>
            <a class="nav-link" href="{{ route('weather.index', ['city' => $city]) }}">&larr; Back to Today</a>
        </section>

        <section class="card forecast-card">
            <form method="GET" action="{{ route('weather.forecast') }}">
                <input
                    type="text"
                    name="city"
                    value="{{ old('city', $city) }}"
                    placeholder="Enter city name, e.g. Dhaka"
                    required
                >
                <button type="submit">Search</button>
            </form>

            @if($error)
                <div class="error">{{ $error }}</div>
            @endif

            @if($forecast)
                <div class="forecast-head">
                    <div class="city">{{ $forecast['city'] }}, {{ $forecast['country'] }}</div>
                    <div class="description">{{ count($forecast['days']) }}-day outlook</div>
                </div>

                <div class="chart-wrap">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">Temperature Trend</div>
                            <div class="chart-sub">Daily high & low across the forecast window</div>
                        </div>
                        <div class="chart-legend">
                            <span class="legend-dot legend-max"></span>High
                            <span class="legend-dot legend-min"></span>Low
                        </div>
                    </div>
                    <div class="chart-canvas">
                        <canvas id="forecastChart"></canvas>
                    </div>
                </div>

                <div class="forecast-grid">
                    @foreach($forecast['days'] as $day)
                        <div class="day-card">
                            <div class="day-label">{{ $day['day_label'] }}</div>
                            <div class="date-label">{{ $day['date_label'] }}</div>
                            <img src="https://openweathermap.org/img/wn/{{ $day['icon'] }}@2x.png" alt="{{ $day['description'] }}">
                            <div class="day-temps">
                                <strong>{{ $day['max'] }}°</strong>
                                <span>{{ $day['min'] }}°</span>
                            </div>
                            <div class="day-desc">{{ $day['description'] }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="updated">Last updated: {{ $forecast['updated_at'] }}</div>

                <script>
                    (function () {
                        const days = @json($forecast['days']);
                        const labels = days.map(d => d.day_label + ' ' + d.date_label);
                        const maxTemps = days.map(d => d.max);
                        const minTemps = days.map(d => d.min);
                        const descriptions = days.map(d => d.description);

                        const canvas = document.getElementById('forecastChart');
                        const ctx = canvas.getContext('2d');

                        const maxGradient = ctx.createLinearGradient(0, 0, 0, 320);
                        maxGradient.addColorStop(0, 'rgba(250, 204, 21, 0.55)');
                        maxGradient.addColorStop(1, 'rgba(250, 204, 21, 0)');

                        const minGradient = ctx.createLinearGradient(0, 0, 0, 320);
                        minGradient.addColorStop(0, 'rgba(56, 189, 248, 0.45)');
                        minGradient.addColorStop(1, 'rgba(56, 189, 248, 0)');

                        const crosshair = {
                            id: 'crosshair',
                            afterDraw(chart) {
                                if (chart.tooltip?._active?.length) {
                                    const x = chart.tooltip._active[0].element.x;
                                    const top = chart.chartArea.top;
                                    const bottom = chart.chartArea.bottom;
                                    const c = chart.ctx;
                                    c.save();
                                    c.beginPath();
                                    c.setLineDash([4, 4]);
                                    c.moveTo(x, top);
                                    c.lineTo(x, bottom);
                                    c.lineWidth = 1;
                                    c.strokeStyle = 'rgba(255,255,255,0.45)';
                                    c.stroke();
                                    c.restore();
                                }
                            }
                        };

                        Chart.defaults.font.family = "'Inter', system-ui, -apple-system, sans-serif";
                        Chart.defaults.font.size = 12;

                        new Chart(canvas, {
                            type: 'line',
                            plugins: [crosshair],
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        label: 'High',
                                        data: maxTemps,
                                        borderColor: '#facc15',
                                        backgroundColor: maxGradient,
                                        borderWidth: 3,
                                        tension: 0.45,
                                        fill: true,
                                        pointRadius: 0,
                                        pointHoverRadius: 7,
                                        pointHoverBackgroundColor: '#facc15',
                                        pointHoverBorderColor: '#fff',
                                        pointHoverBorderWidth: 2,
                                    },
                                    {
                                        label: 'Low',
                                        data: minTemps,
                                        borderColor: '#38bdf8',
                                        backgroundColor: minGradient,
                                        borderWidth: 3,
                                        tension: 0.45,
                                        fill: true,
                                        pointRadius: 0,
                                        pointHoverRadius: 7,
                                        pointHoverBackgroundColor: '#38bdf8',
                                        pointHoverBorderColor: '#fff',
                                        pointHoverBorderWidth: 2,
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: { mode: 'index', intersect: false },
                                layout: { padding: { top: 24, right: 12, bottom: 4, left: 4 } },
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        enabled: true,
                                        backgroundColor: 'rgba(15, 23, 42, 0.92)',
                                        borderColor: 'rgba(255,255,255,0.18)',
                                        borderWidth: 1,
                                        padding: 12,
                                        cornerRadius: 12,
                                        titleColor: '#fff',
                                        titleFont: { weight: '600', size: 13 },
                                        bodyColor: 'rgba(255,255,255,0.92)',
                                        bodyFont: { size: 12 },
                                        bodySpacing: 4,
                                        displayColors: true,
                                        boxWidth: 8,
                                        boxHeight: 8,
                                        boxPadding: 6,
                                        usePointStyle: true,
                                        callbacks: {
                                            title: (items) => items[0]?.label ?? '',
                                            label: (c) => `${c.dataset.label}:  ${c.parsed.y}°C`,
                                            afterBody: (items) => {
                                                const i = items[0]?.dataIndex;
                                                return i != null ? '\n' + descriptions[i] : '';
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        ticks: {
                                            color: 'rgba(255,255,255,0.78)',
                                            font: { size: 12, weight: '500' },
                                            padding: 6,
                                        },
                                        grid: { display: false },
                                        border: { color: 'rgba(255,255,255,0.18)' }
                                    },
                                    y: {
                                        ticks: {
                                            color: 'rgba(255,255,255,0.65)',
                                            callback: v => v + '°',
                                            padding: 8,
                                            maxTicksLimit: 6,
                                        },
                                        grid: {
                                            color: 'rgba(255,255,255,0.08)',
                                            drawTicks: false,
                                        },
                                        border: { display: false },
                                    }
                                },
                                animation: { duration: 900, easing: 'easeOutQuart' },
                            }
                        });
                    })();
                </script>
            @endif
        </section>

        <x-contact-section />
    </main>
</body>

</html>
