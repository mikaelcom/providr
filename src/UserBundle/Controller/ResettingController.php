<?php

namespace UserBundle\Controller;

use FOS\UserBundle\Controller\ResettingController as BaseController;

class ResettingController extends BaseController
{
    use \AppBundle\Controller\Traits\Controller;
    public static function getBodyCssClass()
    {
        return 'resetpass-page access-page has-full-screen-bg';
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
