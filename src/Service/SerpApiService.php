<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class SerpApiService
{

    private HttpClientInterface $httpClient;
    private string $apiKey;

    public function __construct(
        HttpClientInterface $httpClient,
        string $apiKey
    ) {
        $this->httpClient = $httpClient;
        $this->apiKey = $apiKey;
    }

    public function searchNews(string $query): array
    {
        $response = $this->httpClient->request('GET', 'https://serpapi.com/search', [
            'query' => [
                'engine' => 'google_news',
                'q' => $query,
                'hl' => 'mg',
                'api_key' => $this->apiKey,
            ]
        ]);

        return $response->toArray();
    }

    public function extractNewsContext(array $serpData, string $sector): string
    {
        $snippets = [];

        $results = $serpData['news_results'] ?? [];

        $snippets = [];
        foreach ($serpData['news_results'] as $news) {
            $text = $news['title'] . ' ' . ($news['snippet'] ?? '');
            // Vérifier que le texte contient le mot-clé secteur
            if (stripos($text, $sector) !== false) {
                $snippets[] = $text;
            }
        }


        return implode("\n", array_slice($snippets, 0, 5));
    }
}
