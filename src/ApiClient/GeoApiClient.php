<?php

declare(strict_types=1);

namespace App\ApiClient;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

readonly class GeoApiClient
{
    public function __construct(
        private HttpClientInterface $geoApiClient,
    ) {}

    public function fetchCityCoordinates(string $city, ?string $postalCode = null): array
    {
        try {
            $response = $this->geoApiClient->request(Request::METHOD_GET, '/v1/search', [
                'query' => [
                    'name' => $city,
                    'count' => null !== $postalCode ? 10 : 1,
                    'language' => 'fr',
                    'format' => 'json',
                ],
            ]);

            $payload = $response->toArray();
        } catch (ExceptionInterface $exception) {
            throw new ServiceUnavailableHttpException(60, 'Geocoding provider is unavailable.', $exception);
        }

        if (!isset($payload['results'][0]) || !is_array($payload['results'][0])) {
            throw new NotFoundHttpException(sprintf('City "%s" not found.', $city));
        }

        // Si un code postal est fourni, on tente de trouver le résultat correspondant
        // parmi les résultats retournés par l'API (champ "postcodes").
        if (null !== $postalCode) {
            foreach ($payload['results'] as $result) {
                if (
                    isset($result['postcodes'])
                    && is_array($result['postcodes'])
                    && in_array($postalCode, $result['postcodes'], true)
                ) {
                    return $result;
                }
            }
        }

        // Fallback : premier résultat si le code postal ne matche aucun résultat.
        return $payload['results'][0];
    }
}
