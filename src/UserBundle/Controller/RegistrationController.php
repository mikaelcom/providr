<?php

namespace UserBundle\Controller;

use FOS\UserBundle\Controller\RegistrationController as BaseController;

class RegistrationController extends BaseController
{
    use \AppBundle\Controller\Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'signup-page access-page has-full-screen-bg';
    }
    public static function getUpperCssClass()
    {
        return 'upper-wrapper';
    }
    public static function getDisplayNav()
    {
        return false;
    }
}
