<?php

namespace UserBundle\Controller;

use FOS\UserBundle\Controller\RegistrationController as BaseController;

class RegistrationController extends BaseController
{
    use \AppBundle\Controller\Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'gray-bg';
    }
    public static function getUpperCssClass()
    {
        return 'upper-wrapper';
    }
}
