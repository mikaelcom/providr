<?php

namespace AppBundle\File;

use AppBundle\Entity\Wsdl;

interface WsdlFileInterface
{
    public function setWsdl(Wsdl $wsdl);
}

