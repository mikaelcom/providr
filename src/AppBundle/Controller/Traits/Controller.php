<?php

namespace AppBundle\Controller\Traits;

use Symfony\Component\HttpFoundation\Response;

trait Controller {
    public function render($view, array $parameters = array(), Response $response = null)
    {
        $parameters['_route'] = $this->get('request_stack')
            ->getCurrentRequest()
            ->get('_route');
        return parent::render($view, $parameters, $response);
    }
}

