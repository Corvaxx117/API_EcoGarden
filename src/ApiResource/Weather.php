<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use App\Provider\WeatherProvider;

#[ApiResource(
    shortName: 'Weather',
    // normalizationContext: ['groups' => ['weather:read']],
    operations: [
        new Get(
            uriTemplate: '/weather',
            provider: WeatherProvider::class,
            security: "is_granted('ROLE_USER')",
            openapi: new OpenApiOperation(
                summary: 'Get weather using the current user city',
                security: [['JWT' => []]]
            )
        ),
        new Get(
            uriTemplate: '/weather/{city}',
            provider: WeatherProvider::class,
            security: "is_granted('ROLE_USER')",
            openapi: new OpenApiOperation(
                summary: 'Get weather for a given city',
                security: [['JWT' => []]]
            )
        ),
    ]
)]
final class Weather
{
    #[ApiProperty(identifier: true)]
    public string $city;

    public ?string $country = null;

    public float $temperatureCelsius;

    public float $apparentTemperatureCelsius;

    public int $relativeHumidity;

    public float $windSpeedKmH;

    public int $weatherCode;

    public string $weatherLabel;

    public string $updatedAt;
}
