<?php
namespace UserBundle\EventListener;

use FOS\UserBundle\Event\GetResponseNullableUserEvent;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\DependencyInjection\Container;

class UserListener
{
    protected $container;
    public function __construct(Container $container)
    {
        $this->container = $container;
    }
    /**
     * @param GetResponseNullableUserEvent $event
     * @return Response
     */
    public function onResettingSendEmailInitialize(GetResponseNullableUserEvent $event)
    {
        $user = $event->getUser();
        if (null === $user) {
            $event->setResponse(new Response($this->container->get('templating')
                ->render('UserBundle:Resetting:request.html.twig', array(
                'invalid_username' => $event->getRequest()->request->get('username'),
                '_route' => $event->getRequest()
                    ->get('_route'),
                '_upperClass' => 'upper-wrapper',
                '_upperID' => 'wrap',
                '_bodyClass' => 'gray-bg fos-user-form',
                '_ctrl' => null
            ))));
        }
    }
}
