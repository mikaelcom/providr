<?php

namespace App\File;

use App\Entity\Wsdl;

interface WsdlFileInterface
{
    public function setWsdl(Wsdl $wsdl);
}
