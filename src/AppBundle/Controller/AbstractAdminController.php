<?php
namespace AppBundle\Controller;

class AbstractAdminController extends AbstractProjectController
{
    protected function getDomain()
    {
        return self::DOMAIN_ADMIN;
    }
}

