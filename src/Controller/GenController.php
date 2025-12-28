<?php

namespace App\Controller;

use App\Form\ArticleGenerateType;
use App\Service\SerpApiService;
use App\Service\ArticleGeneratorService;
use App\Service\HuggingFaceService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Service\MarkdownService;
use Symfony\Component\HttpFoundation\JsonResponse;

#[IsGranted('ROLE_USER')]
class GenController extends AbstractController
{
    #[Route('/generation', name: 'app_gen')]
    public function generate(
        Request $request,
        SerpApiService $serpApi,
        HuggingFaceService $mistral,
        ArticleGeneratorService $promptBuilder,
        MarkdownService $markdownService
    ): Response {
        if (!$this->isGranted('ROLE_COMPLETED')) {
        return $this->redirectToRoute('app_profile');
    }
        $form = $this->createForm(ArticleGenerateType::class);
        $form->handleRequest($request);

        $generatedArticle = null;

        // ... 

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            $subject   = $data['subject'];
            $minLength = 10;
            $maxLength = (int) $data['maxLength'];

            /** @var \App\Entity\User $user */
            $user = $this->getUser();

            // Récupération des données depuis l'entité User
            // (Adaptez les noms des méthodes selon vos getters : getSecteur, getTon, etc.)
            $sector = $user->getSector() ?? 'Généraliste';
            $tone   = $user->getTone() ?? 'Professionnel';

            // 1️⃣ Contexte via SerpAPI
            $serpData = $serpApi->searchNews($subject);
            $context = $serpApi->extractNewsContext($serpData, $sector);


            // 2️⃣ Construction du prompt
            $prompt = $promptBuilder->buildPrompt(
                $user,
                $subject,
                $context,
                $minLength,
                $maxLength
            );

            // 3️⃣ Génération via l'IA (On passe les infos de la BDD ici)
            $generatedArticle = $mistral->generateArticle(
                $prompt,
                $sector,
                $tone,
                $maxLength,
                $serpApi
            );
        }
        if (!empty($generatedArticle)) {
            $texthtml = $markdownService->toHtml($generatedArticle);
        } else {
            $texthtml = '';
        }

        return $this->render('gen/index.html.twig', [
            'form' => $form->createView(),
            'generatedArticle' => $texthtml,
        ]);
    }


    #[Route('/save-article', name: 'save_article', methods: ['POST'])]
    public function saveArticle(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $articleHtml = $data['article'] ?? '';

        // Ici tu peux enregistrer $articleHtml dans la base de données
        // ou le convertir en Markdown si tu veux
        // Exemple :
        // $articleEntity->setContent($articleHtml);
        // $this->em->persist($articleEntity);
        // $this->em->flush();

        return $this->json(['success' => true]);
    }

}
