<?php

namespace App\EventListener;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Bundle\SecurityBundle\Security as SecurityBundleSecurity;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use App\Entity\User;


class ProfileCompletionListener implements EventSubscriberInterface
{
    public function __construct(private SecurityBundleSecurity $security, private UrlGeneratorInterface $urlGenerator) {}

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $user = $this->security->getUser();

        /** @var User|null $user */
        if (!$user instanceof User) {
            return;
        }

        // Routes autorisées même sans profil complété
        $allowedRoutes = [
            'app_profile',
            'app_logout',
        ];

        $route = $event->getRequest()->attributes->get('_route');

        // Si la route n'a pas encore été résolue, ne pas intervenir.
        if (null === $route) {
            return;
        }

        $completed = $user->isCompleted() === true;

        if (!$completed) {
            // profil incomplet: autoriser uniquement certaines routes
            if (!in_array($route, $allowedRoutes, true)) {
                $event->setResponse(
                    new RedirectResponse($this->urlGenerator->generate('app_profile'))
                );
            }
            return;
        }

        // profil complété: rediriger vers app_gen si on est sur une autre route
        $allowedRoutesWhenCompleted = [
            'app_gen',
            'app_logout',
        ];

        if (!in_array($route, $allowedRoutesWhenCompleted, true)) {
            $event->setResponse(
                new RedirectResponse($this->urlGenerator->generate('app_gen'))
            );
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 10],
        ];
    }
}
