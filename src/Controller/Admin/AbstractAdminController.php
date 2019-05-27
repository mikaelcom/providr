<?php

namespace App\Controller\Admin;

use App\Controller\AbstractProjectController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\User;
use App\Entity\WsdlPackage;
use App\Payment\AbstractPayment;
use App\Entity\WsdlVersion;
use App\Entity\Wsdl;

abstract class AbstractAdminController extends AbstractProjectController
{
    protected $paymentMethods = [];

    public function setPaymentMethods(array $paymentMethods): AbstractAdminController
    {
        $this->paymentMethods = $paymentMethods;

        return $this;
    }

    protected function getDomain()
    {
        return self::DOMAIN_ADMIN;
    }

    /**
     * Used to pass some default parameters.
     *
     * @param string   $view
     * @param array    $parameters
     * @param Response $response
     *
     * @return Response
     *
     * @throws \Exception
     */
    public function render(string $view, array $parameters = [], ?Response $response = null): Response
    {
        if ($this->getUser() instanceof User) {
            $parameters['user'] = $this->getUser();
        }

        return parent::render($view, $parameters, $response);
    }

    /**
     * @param string $method
     *
     * @return AbstractPayment
     */
    protected function getPaymentServiceForMethod($method)
    {
        return $this->paymentMethods[$method];
    }

    /**
     * @param string $fileName
     *
     * @return string
     */
    public function getClassUrl($fileName)
    {
        return $this->getUrl('view_project_package_file', [
            'id' => $this->getWsdl()->getId(),
            'versionId' => $this->getWsdlVersion()->getId(),
            'packageId' => $this->getWsdlPackage()->getId(),
            'fileName' => ltrim($fileName, '/'),
        ]);
    }

    /**
     * @param Request $request
     * @param bool    $throwNotFoundException
     *
     * @return WsdlPackage
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    protected function getPackage(Request $request, $throwNotFoundException = true)
    {
        return $this->getWsdlPackageRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $request->attributes->getInt('packageId'), $this->getUser(), $throwNotFoundException);
    }

    /**
     * @param Request $request
     * @param bool    $throwNotFoundException
     *
     * @return WsdlVersion
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    protected function getVersion(Request $request, $throwNotFoundException = true)
    {
        return $this->getWsdlVersionRepository()->findOneByIdsAndUser($request->attributes->getInt('id'), $request->attributes->getInt('versionId'), $this->getUser(), $throwNotFoundException);
    }

    /**
     * @param Request $request
     * @param bool    $throwNotFoundException
     *
     * @return Wsdl
     *
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    protected function getProject(Request $request, $throwNotFoundException = true)
    {
        return $this->getWsdlRepository()->findOneByIdAndUser($request->attributes->getInt('id'), $this->getUser(), $throwNotFoundException);
    }
}
