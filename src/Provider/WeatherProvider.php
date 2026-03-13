<?php

namespace App\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\ApiClient\GeoApiClient;
use App\ApiClient\OpenMeteoClient;
use App\ApiResource\Weather;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Provider custom pour Weather:
 * - récupère la météo depuis une API externe (Open-Meteo)
 * - utilise le cache pour limiter les appels à l'API externe
 * - détermine la ville à partir de l'URI ou du profil utilisateur
 */
final class WeatherProvider implements ProviderInterface
{
    public function __construct(
        private readonly OpenMeteoClient $openMeteoClient,
        private readonly GeoApiClient $geoApiClient,
        private readonly CacheInterface $cache,
        private readonly Security $security,
    ) {}

    /**
     * Point d'entrée appelé par API Platform pour les opérations Get configurées avec ce provider (ici /api/weather et /api/weather/{city}).
     * @return Weather
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Weather
    {
        [$city, $postalCode] = $this->resolveCityAndPostalCode($uriVariables);
        $cacheKey = 'weather.' . md5(mb_strtolower(trim($city)) . '.' . ($postalCode ?? ''));

        /** @var array<string, mixed> $payload */
        $payload = $this->cache->get($cacheKey, function (ItemInterface $item) use ($city, $postalCode): array {
            $item->expiresAfter(1800); // 30 minutes

            $geo = $this->geoApiClient->fetchCityCoordinates($city, $postalCode);
            $weather = $this->openMeteoClient->fetchCurrentWeather((float) $geo['latitude'], (float) $geo['longitude']);

            // Ici on a besoin de ces données qu'une seule fois, sinon on pourrait créé un modele pour gérer ça
            return [
                'city' => (string) ($geo['name'] ?? $city),
                'country' => isset($geo['country']) ? (string) $geo['country'] : null,
                'temperatureCelsius' => (float) ($weather['temperature_2m'] ?? 0.0),
                'apparentTemperatureCelsius' => (float) ($weather['apparent_temperature'] ?? 0.0),
                'relativeHumidity' => (int) ($weather['relative_humidity_2m'] ?? 0),
                'windSpeedKmH' => (float) ($weather['wind_speed_10m'] ?? 0.0),
                'weatherCode' => (int) ($weather['weather_code'] ?? -1),
                'weatherLabel' => (string) ($weather['weather_label'] ?? 'Unknown'),
                'updatedAt' => (string) ($weather['time'] ?? (new \DateTimeImmutable())->format(\DateTimeInterface::ATOM)),
            ];
        });

        $resource = new Weather();
        $resource->city = (string) $payload['city'];
        $resource->country = is_string($payload['country']) ? $payload['country'] : null;
        $resource->temperatureCelsius = (float) $payload['temperatureCelsius'];
        $resource->apparentTemperatureCelsius = (float) $payload['apparentTemperatureCelsius'];
        $resource->relativeHumidity = (int) $payload['relativeHumidity'];
        $resource->windSpeedKmH = (float) $payload['windSpeedKmH'];
        $resource->weatherCode = (int) $payload['weatherCode'];
        $resource->weatherLabel = (string) $payload['weatherLabel'];
        $resource->updatedAt = (string) $payload['updatedAt'];

        return $resource;
    }

    /**
     * Détermine la ville et le code postal à utiliser pour la requête météo.
     * Priorité 1 : la ville passée dans l'URI (/api/weather/{city}) — sans code postal.
     * Priorité 2 : la ville (et éventuellement le code postal) du profil utilisateur connecté.
     *
     * @return array{0: string, 1: string|null} [city, postalCode]
     */
    private function resolveCityAndPostalCode(array $uriVariables): array
    {
        if (isset($uriVariables['city']) && '' !== trim((string) $uriVariables['city'])) {
            return [trim((string) $uriVariables['city']), null];
        }

        $user = $this->security->getUser();
        if (!$user instanceof User) {
            throw new BadRequestHttpException('Unable to resolve current authenticated user.');
        }

        $city = $user->getCity();
        if (null === $city || '' === trim($city)) {
            throw new BadRequestHttpException('City is missing on current user profile.');
        }

        return [trim($city), $user->getPostalCode()];
    }
}
