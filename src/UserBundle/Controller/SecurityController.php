<?php

namespace UserBundle\Controller;

use FOS\UserBundle\Controller\SecurityController as BaseController;

class SecurityController extends BaseController
{
    use \AppBundle\Controller\Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'login-page access-page has-full-screen-bg';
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
