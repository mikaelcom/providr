<?php

namespace AppBundle\Controller\Admin;

use AppBundle\Controller\AbstractProjectController;
use Symfony\Component\HttpFoundation\Response;
use AppBundle\Entity\User;

class AbstractAdminController extends AbstractProjectController
{
    protected function getDomain()
    {
        return self::DOMAIN_ADMIN;
    }
    /**
     * Used to pass some default parameters
     * @param string $view
     * @param array $parameters
     * @param Response $response
     */
    public function render($view, array $parameters = array(), Response $response = null)
    {
        if ($this->getUser() instanceof User) {
            $parameters['user'] = $this->getUser();
        }
        return parent::render($view, $parameters, $response);
    }
}
