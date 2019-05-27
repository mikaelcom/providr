<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Debug\Exception\FlattenException;

final class ExceptionController extends AbstractController
{
    use Traits\Controller;

    public static function getBodyCssClass()
    {
        return 'gray-bg';
    }

    public function __invoke(FlattenException $exception)
    {
        if (in_array($exception->getStatusCode(), [
            403,
            404,
        ])) {
            return $this->render(sprintf('Exception/error%s.html.twig', $exception->getStatusCode()));
        }

        return $this->render('Exception/error.html.twig');
    }
}
