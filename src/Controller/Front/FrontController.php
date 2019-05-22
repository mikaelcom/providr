<?php

namespace App\Controller\Front;

use App\File\WsdlPackageContainerAwareFile;

class FrontController extends AbstractFrontController
{
    /**
     * @param WsdlPackageContainerAwareFile $packageFile
     * @param string                        $message
     *
     * @return string
     */
    public function cleanExceptionMessage(WsdlPackageContainerAwareFile $packageFile, $message)
    {
        // don't display error message content on frontend!
        return '';
    }

    public function displayLeftMenu()
    {
        return false;
    }

    public function displaySearch()
    {
        return false;
    }
}
