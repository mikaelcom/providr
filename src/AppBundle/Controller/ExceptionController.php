<?php

namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\Debug\Exception\FlattenException;

class ExceptionController extends Controller
{
    use Traits\Controller;
    public function __construct(Container $container)
    {
        $this->setContainer($container);
    }
    public static function getBodyCssClass()
    {
        return 'gray-bg';
    }
    public function showExceptionAction(FlattenException $exception)
    {
        if (in_array($exception->getStatusCode(), array(
            403,
            404,
        ))) {
            return $this->render(sprintf('AppBundle:Exception:error%s.html.twig', $exception->getStatusCode()));
        }
        return $this->render('AppBundle:Exception:error.html.twig');
    }
}
