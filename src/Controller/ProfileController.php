<?php

namespace App\Controller;

use App\Form\CompleteProfileType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Entity\User;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\SecurityBundle\Security as SecurityBundleSecurity;

final class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    #[IsGranted('ROLE_USER')]
    public function index(
        Request $request,
        EntityManagerInterface $em,
        SecurityBundleSecurity $security
    ): Response {
        $user = $this->getUser();

        /** @var User|null $user */
        if (!$user instanceof User) {
            throw new \LogicException('Authenticated user is not an instance of App\\Entity\\User.');
        }

        $form = $this->createForm(CompleteProfileType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setIsCompleted(true);
            // Conserver au moins ROLE_USER en base et ajouter ROLE_COMPLETED
            $user->setRoles(['ROLE_USER', 'ROLE_COMPLETED']);
            $em->flush();

            // Ré-authentifier l'utilisateur pour mettre à jour le token en session
            $security->login($user);

            return $this->redirectToRoute('app_gen');
        }

        return $this->render('profile/index.html.twig', [
            'form' => $form,
        ]);
    }
}
