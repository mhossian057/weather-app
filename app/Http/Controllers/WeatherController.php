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
}
