<?php

namespace AppBundle\Controller\Admin;

use AppBundle\Controller\AbstractProjectController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Entity\User;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Payment\AbstractPayment;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\Wsdl;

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
    public function render($view, array $parameters = [], Response $response = null)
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
        return $this->getUrl('view_project_package_file', [
            'id' => $this->getWsdl()->getId(),
            'versionId' => $this->getWsdlVersion()->getId(),
            'packageId' => $this->getWsdlPackage()->getId(),
            'fileName' => $fileName,
        ]);
    }
    /**
     * @param Request $request
     * @return WsdlPackage
     */
    protected function getPackage(Request $request, $throwNotFoundException = true)
    {
        return $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser(), $throwNotFoundException);
    }
    /**
     * @param Request $request
     * @return WsdlVersion
     */
    protected function getVersion(Request $request, $throwNotFoundException = true)
    {
        return $this->getWsdlVersionRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $this->getUser(), $throwNotFoundException);
    }
    /**
     * @param Request $request
     * @return Wsdl
     */
    protected function getProject(Request $request, $throwNotFoundException = true)
    {
        return $this->getWsdlRepository()->findOneByIdAndUser($request->attributes->getInt('id'), $this->getUser(), $throwNotFoundException);
    }
}
