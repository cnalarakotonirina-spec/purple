<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use App\Service\SerpApiService;

class HuggingFaceService
{
    public function __construct(
        private HttpClientInterface $client,
        #[Autowire('%groq.api_key%')] private string $apiKey
    ) {}


    public function generateArticle(string $topic, string $sector, string $tone, int $maxTokens, SerpApiService $serpApiService): string
    {
        $url = 'https://api.groq.com/openai/v1/chat/completions';
        $newsData = $serpApiService->searchNews($topic);
        $newsContext = $serpApiService->extractNewsContext($newsData, $sector);


        try {
            // CORRECTION ICI : Il faut absolument utiliser 'POST'
            // L'erreur précédente venait du fait que c'était 'GET' (ou par défaut)
            $response = $this->client->request('POST', $url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'openai/gpt-oss-120b', // Modèle Groq valide  'model' => 'llama-3.3-70b-versatile',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => "
                                    Rôle :
                                        Tu es un social media manager expert Facebook, spécialisé dans la création de publications engageantes, claires et orientées interaction  dans le secteur $sector.

                                    Objectif :
                                        Générer une publication Facebook optimisée à partir des donné suivant : $topic
                                        Utilise les ACTUALITÉS RÉCENTES suivantes : $newsContext dois t'appuyer sur ces informations pour enrichir l'article,


                                    Consignes de rédaction :
                                        (Important)Ignore toute information hors secteur et rédige uniquement sur $sector.
                                        Adapter le ton à Facebook : naturel, humain, conversationnel et authentique mais Ton style est $tone.
                                        Accrocher dès les 2 premières lignes (hook fort, question ou affirmation marquante)
                                        Utiliser des phrases courtes et aérées
                                        Inclure 1 à 2 questions pour encourager les commentaires
                                        Intégrer un appel à l’action clair (commenter, partager, réagir, cliquer, etc.)
                                        Utiliser des emojis avec parcimonie, uniquement s’ils renforcent le message
                                        Éviter le jargon excessif et rester accessible
                                        Mettre en avant la valeur pour le lecteur (information, inspiration ou utilité)
                                        Bonnes pratiques Facebook à respecter :
                                        Pas plus de 3 à 5 hashtags, placés en fin de publication
                                        Hashtags pertinents et lisibles (pas de hashtags génériques inutiles)
                                        Tu écris en Markdown.
                                        sans les citer comme sources explicites.
                                        L’article doit etre inferieur a $maxTokens mots.
                                        Tu dois TOUJOURS terminer l’article par une conclusion complète.
                                        garder seulement le grand titre et enlever toute sous titre.
                                        Ne coupe jamais une phrase. Ne réponds jamais par autre chose que l’article demandé.
                                        Éviter le ton trop promotionnel ou publicitaire
                                    Format attendu :
                                        Texte prêt à être publié sur Facebook
                                        Structure claire avec retours à la ligne
                                        Langue : français"
                        ],
                        [
                            'role' => 'user',
                            'content' => $topic
                        ],
                    ],
                    'temperature' => 0.7,
                    'stream' => false,
                ],
            ]);
            if ($response->getStatusCode() !== 200) {
                return "Erreur API Groq (" . $response->getStatusCode() . ") : " . $response->getContent(false);
            }

            $data = $response->toArray();
            return $data['choices'][0]['message']['content'] ?? 'Aucun contenu généré.';
        } catch (\Exception $e) {
            return "Une erreur est survenue : " . $e->getMessage();
        }
    }
}
