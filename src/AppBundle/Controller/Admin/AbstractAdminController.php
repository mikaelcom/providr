<?php

namespace AppBundle\Controller\Admin;

use AppBundle\Controller\AbstractProjectController;
use Symfony\Component\HttpFoundation\Response;
use AppBundle\Entity\User;
use AppBundle\Payment\AbstractPayment;

class AbstractAdminController extends AbstractProjectController
{
    protected function getDomain()
    {
        return self::DOMAIN_ADMIN;
    }
    /**
     * Used to pass some default parameters
     * @param string $view
     * @param array $parameters
     * @param Response $response
     */
    public function render($view, array $parameters = array(), Response $response = null)
    {
        if ($this->getUser() instanceof User) {
            $parameters['user'] = $this->getUser();
        }
        return parent::render($view, $parameters, $response);
    }
    /**
     * @param string $method
     * @return AbstractPayment
     */
    protected function getPaymentServiceForMethod($method)
    {
        return $this->get(sprintf('providr.%s_payment', $method));
    }
    /**
     * @param string $fileName
     * @return string
     */
    public function getClassUrl($fileName)
    {
        return $this->getUrl('view_project_package_file', array(
            'id' => $this->getWsdl()->getId(),
            'versionId' => $this->getWsdlVersion()->getId(),
            'packageId' => $this->getWsdlPackage()->getId(),
            'fileName' => $fileName,
        ));
    }
}
