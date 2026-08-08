<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Weather Broadcast</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/weather.css') }}">
</head>

<body>
    <main class="app">
        <section class="hero">
            <div class="badge">Live Weather Broadcast</div>
            <h1> Today's Weather, Beautifully Updated</h1>
            <p>
                Search any city and get a clean weather update with temperature,
                wind speed, humidity, pressure, and real-time condition.
            </p>
        </section>

        <section class="card">
            <form method="GET" action="{{ route('weather.index') }}">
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
                <div class="error">
                    {{ $error }}
                </div>
            @endif

            @if($weather)
                <div class="weather-main">
                    <img src="https://openweathermap.org/img/wn/{{ $weather['icon'] }}@4x.png"
                         alt="{{ $weather['description'] }}">
                    <div class="temp">{{ $weather['temperature'] }}°C</div>
                    <div class="city">{{ $weather['city'] }}, {{ $weather['country'] }}</div>
                    <div class="description"> {{ $weather['description'] }}</div>
                </div>
                <div class="stats">
                    <div class="stat">
                        <span>Feels Like</span>
                        <strong>{{ $weather['feels_like'] }}°C</strong>
                    </div>

                    <div class="stat">
                        <span>Humidity</span>
                        <strong>{{ $weather['humidity'] }}%</strong>
                    </div>

                    <div class="stat">
                        <span>Wind Speed</span>
                        <strong>{{ $weather['wind'] }} m/s</strong>
                    </div>

                    <div class="stat">
                        <span>Pressure</span>
                        <strong>{{ $weather['pressure'] }} hPa</strong>
                    </div>
                </div>
                <div class="updated">Last updated: {{ $weather['updated_at'] }}</div>
                <a class="nav-link nav-link-center" href="{{ route('weather.forecast', ['city' => $city]) }}">View 5-day forecast &rarr;</a>
            @endif
        </section>

        <x-contact-section />
    </main>
</body>

</html>
