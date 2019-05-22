<?php

namespace App\EventListener;

use FOS\UserBundle\Event\GetResponseNullableUserEvent;
use Symfony\Component\HttpFoundation\Response;
use Psr\Container\ContainerInterface;
use Twig\Environment;

class UserListener
{
    protected $twig;

    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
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
}
