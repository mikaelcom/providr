<?php
namespace AppBundle\Controller\Admin;

use AppBundle\Controller\AbstractProjectController;

class AbstractAdminController extends AbstractProjectController
{
    protected function getDomain()
    {
        return self::DOMAIN_ADMIN;
    }
}

