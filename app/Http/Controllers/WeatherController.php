<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function index(Request $request)
    {
        $city = trim($request->query('city', 'Dhaka'));
        $weather = null;
        $error = null;

        if(!config('services.openweather.key')){
            $error = 'OpenWeather API key is missing. Please add OPENWEATHER_API_KEY in your .env file.';
            return view('weather', compact('city', 'weather', 'error'));
        }

        try{

            $weather = Cache::remember('weather_' . strtolower($city), now()->addMinutes(10), function() use ($city){
                $geoResponse = Http::timeout(10)->get(
                    config('services.openweather.base_url') . '/geo/1.0/direct',
                    [
                        'q' => $city,
                        'limit' => 1,
                        'appid' => config('services.openweather.key'),
                    ]
                );

                if($geoResponse->failed() || empty($geoResponse->json())){
                    throw new \Exception('City not found, Please try another city name.');
                }

                $location = $geoResponse->json()[0];

                $weatherResponse = Http::timeout(10)->get(
                    config('services.openweather.base_url') . '/data/2.5/weather',
                    [
                        'lat' => $location['lat'],
                        'lon' => $location['lon'],
                        'units' => 'metric',
                        'appid' => config('services.openweather.key'),
                        'lang' => 'en',
                    ]
                );

                if($weatherResponse->failed()){
                    throw new \Exception('Weather data not found for the specified city. Please try again later.');
                }

                $data = $weatherResponse->json();

                return [
                    'city' => $data['name'] ?? ($location['name'] ?? ''),
                    'country' => $data['sys']['country'] ?? $location['country'] ?? '',
                    'temperature' => round($data['main']['temp']),
                    'feels_like' => round($data['main']['feels_like']),
                    'humidity' => $data['main']['humidity'],
                    'pressure' => $data['main']['pressure'],
                    'wind' => $data['wind']['speed'],
                    'description' => ucfirst($data['weather'][0]['description'] ?? 'Weather update'),
                    'icon' => $data['weather'][0]['icon'] ?? '01d',
                    'updated_at' => now()->format('h:i A, d M Y'),
                ];


            });


        } catch(\Throwable $e){
            $error = 'Failed to fetch weather data. Please try again later. Error: ' . $e->getMessage();
        }

        return view('weather', compact('city', 'weather', 'error'));
    }

    public function forecast(Request $request)
    {
        $city = trim($request->query('city', 'Dhaka'));
        $forecast = null;
        $error = null;

        if(!config('services.openweather.key')){
            $error = 'OpenWeather API key is missing. Please add OPENWEATHER_API_KEY in your .env file.';
            return view('forecast', compact('city', 'forecast', 'error'));
        }

        try{
            $forecast = Cache::remember('forecast_' . strtolower($city), now()->addMinutes(30), function() use ($city){
                $geoResponse = Http::timeout(10)->get(
                    config('services.openweather.base_url') . '/geo/1.0/direct',
                    [
                        'q' => $city,
                        'limit' => 1,
                        'appid' => config('services.openweather.key'),
                    ]
                );

                if($geoResponse->failed() || empty($geoResponse->json())){
                    throw new \Exception('City not found, Please try another city name.');
                }

                $location = $geoResponse->json()[0];

                $forecastResponse = Http::timeout(10)->get(
                    config('services.openweather.base_url') . '/data/2.5/forecast',
                    [
                        'lat' => $location['lat'],
                        'lon' => $location['lon'],
                        'units' => 'metric',
                        'appid' => config('services.openweather.key'),
                        'lang' => 'en',
                    ]
                );

                if($forecastResponse->failed()){
                    throw new \Exception('Forecast data not available for the specified city.');
                }

                $data = $forecastResponse->json();
                $days = [];

                foreach($data['list'] ?? [] as $entry){
                    $date = substr($entry['dt_txt'], 0, 10);
                    $hour = (int) substr($entry['dt_txt'], 11, 2);

                    if(!isset($days[$date])){
                        $days[$date] = [
                            'date' => $date,
                            'temps' => [],
                            'icon' => $entry['weather'][0]['icon'] ?? '01d',
                            'description' => ucfirst($entry['weather'][0]['description'] ?? ''),
                            'humidity' => [],
                            'wind' => [],
                            'midday_diff' => 24,
                        ];
                    }

                    $days[$date]['temps'][] = $entry['main']['temp'];
                    $days[$date]['humidity'][] = $entry['main']['humidity'];
                    $days[$date]['wind'][] = $entry['wind']['speed'];

                    $diff = abs($hour - 12);
                    if($diff < $days[$date]['midday_diff']){
                        $days[$date]['midday_diff'] = $diff;
                        $days[$date]['icon'] = $entry['weather'][0]['icon'] ?? '01d';
                        $days[$date]['description'] = ucfirst($entry['weather'][0]['description'] ?? '');
                    }
                }

                $summaries = [];
                foreach($days as $day){
                    $summaries[] = [
                        'date' => $day['date'],
                        'day_label' => date('D', strtotime($day['date'])),
                        'date_label' => date('M j', strtotime($day['date'])),
                        'min' => round(min($day['temps'])),
                        'max' => round(max($day['temps'])),
                        'avg' => round(array_sum($day['temps']) / count($day['temps'])),
                        'humidity' => round(array_sum($day['humidity']) / count($day['humidity'])),
                        'wind' => round(array_sum($day['wind']) / count($day['wind']), 1),
                        'icon' => $day['icon'],
                        'description' => $day['description'],
                    ];
                }

                return [
                    'city' => $data['city']['name'] ?? $location['name'] ?? '',
                    'country' => $data['city']['country'] ?? $location['country'] ?? '',
                    'days' => array_values($summaries),
                    'updated_at' => now()->format('h:i A, d M Y'),
                ];
            });
        } catch(\Throwable $e){
            $error = 'Failed to fetch forecast data. ' . $e->getMessage();
        }

        return view('forecast', compact('city', 'forecast', 'error'));
    }
}
