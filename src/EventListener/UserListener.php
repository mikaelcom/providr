<?php

namespace App\EventListener;

use App\Event\DeleteUserEvent;
use Doctrine\Common\Persistence\ManagerRegistry;
use FOS\UserBundle\Event\FormEvent;
use FOS\UserBundle\Event\GetResponseNullableUserEvent;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Twig\Environment;

class UserListener extends AbstractListener
{
    protected $twig;
    protected $routing;

    public function __construct(
        Environment $twig,
        RouterInterface $routing,
        ManagerRegistry $registry
    ) {
        parent::__construct($registry);
        $this->twig = $twig;
        $this->routing = $routing;
    }

    /**
     * @param GetResponseNullableUserEvent $event
     *
     * @throws \Twig\Error\Error
     */
    public function onResettingSendEmailInitialize(GetResponseNullableUserEvent $event)
    {
        $user = $event->getUser();
        if (null === $user) {
            $event->setResponse(new Response($this->twig->render('UserBundle/Resetting/request.html.twig', [
                'invalid_username' => $event->getRequest()->request->get('username'),
                '_route' => $event->getRequest()->get('_route'),
                '_upperClass' => 'upper-wrapper',
                '_upperID' => 'wrap',
                '_bodyClass' => 'gray-bg fos-user-form',
                '_ctrl' => null,
            ])));
        }
    }

    public function onRegistrationSuccess(FormEvent $event)
    {
        $event->setResponse(new RedirectResponse($this->routing->generate('admin_dashboard')));
    }

    public function onResetSuccess(FormEvent $event)
    {
        $event->setResponse(new RedirectResponse($this->routing->generate('admin_dashboard')));
    }

    public function onDeleteUser(DeleteUserEvent $event)
    {
        $this->getUserRepository()->deleteById($event->getUser()->getId());
    }
}
