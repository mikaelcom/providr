<?php
namespace AppBundle\Controller;

class AbstractPublicController extends AbstractProjectController
{
    protected function getDomain()
    {
        return self::DOMAIN_PUBLIC;
    }
}

