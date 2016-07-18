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
        $parameters['_upperClass'] = static::getUpperCssClass();
        $parameters['_upperID'] = static::getUpperID();
        $parameters['_bodyClass'] = static::getBodyCssClass();
        $parameters['_displayNav'] = static::getDisplayNav();
        $parameters['_ctrl'] = $this;
        return parent::render($view, $parameters, $response);
    }
    /**
     * Default body class
     * @return string
     */
    public static function getBodyCssClass()
    {
        return 'controller';
    }
    /**
     * Default upper class
     * @return string
     */
    public static function getUpperCssClass()
    {
        return 'upper';
    }
    /**
     * Default upper ID
     * @return string
     */
    public static function getUpperID()
    {
        return 'wrap';
    }
    /**
     * Default nav display
     * @return bool
     */
    public static function getDisplayNav()
    {
        return true;
    }
}

