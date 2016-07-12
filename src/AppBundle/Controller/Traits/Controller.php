<?php

namespace AppBundle\Controller\Traits;

use Symfony\Component\HttpFoundation\Response;

trait Controller {
    /**
     * Used to pass some default parameters
     * @param string $view
     * @param array $parameters
     * @param Response $response
     */
    public function render($view, array $parameters = array(), Response $response = null)
    {
        $parameters['_route'] = $this->get('request_stack')
            ->getCurrentRequest()
            ->get('_route');
        $parameters['_bodyClass'] = $this->getBodyClass();
        return parent::render($view, $parameters, $response);
    }
    /**
     * Default body class
     * @return string
     */
    public function getBodyClass()
    {
        return 'controller';
    }
}

