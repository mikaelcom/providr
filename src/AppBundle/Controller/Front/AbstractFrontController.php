<?php

namespace AppBundle\Controller\Front;

use AppBundle\Controller\AbstractProjectController;

class AbstractFrontController extends AbstractProjectController
{
    protected function getDomain()
    {
        return self::DOMAIN_PUBLIC;
    }
}

