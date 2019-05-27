<?php

namespace App\Controller\Front;

use App\Controller\AbstractProjectController;

abstract class AbstractFrontController extends AbstractProjectController
{
    protected function getDomain()
    {
        return self::DOMAIN_PUBLIC;
    }
}
