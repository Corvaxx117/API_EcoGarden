<?php

declare(strict_types=1);

namespace App\ApiClient;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;


readonly class OpenMeteoClient
{
    public function __construct(
        private HttpClientInterface $openMeteoClient,
    ) {}

    /**
     * Permet de récupérer les données météo actuelles pour des coordonnées géographiques données en interrogeant l'API d'Open-Meteo.
     * @return array<string, mixed>
     */
    public function fetchCurrentWeather(float $latitude, float $longitude): array
    {
        try {
            $response = $this->openMeteoClient->request(Request::METHOD_GET, '/v1/forecast', [
                'query' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current' => 'temperature_2m,apparent_temperature,relative_humidity_2m,weather_code,wind_speed_10m',
                    'timezone' => 'auto',
                ],
            ]);

            $payload = $response->toArray();
        } catch (ExceptionInterface $exception) {
            throw new ServiceUnavailableHttpException(60, 'Weather provider is unavailable.', $exception);
        }

        if (!isset($payload['current']) || !is_array($payload['current'])) {
            throw new ServiceUnavailableHttpException(60, 'Weather data is unavailable.');
        }

        $current = $payload['current'];
        $current['weather_label'] = $this->weatherCodeToLabel((int) ($current['weather_code'] ?? -1));

        return $current;
    }

    /**
     * Convertit un code météo numérique Open-Meteo en libellé lisible.
     */
    private function weatherCodeToLabel(int $code): string
    {
        return match (true) {
            0 === $code => 'Clear sky',
            1 === $code || 2 === $code || 3 === $code => 'Partly cloudy',
            45 === $code || 48 === $code => 'Fog',
            in_array($code, [51, 53, 55, 56, 57], true) => 'Drizzle',
            in_array($code, [61, 63, 65, 66, 67], true) => 'Rain',
            in_array($code, [71, 73, 75, 77], true) => 'Snow',
            in_array($code, [80, 81, 82], true) => 'Rain showers',
            in_array($code, [85, 86], true) => 'Snow showers',
            in_array($code, [95, 96, 99], true) => 'Thunderstorm',
            default => 'Unknown',
        };
    }
}
