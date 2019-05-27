<?php

namespace App\Controller;

use InvalidArgumentException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Wsdl;
use App\Entity\WsdlVersion;
use App\Entity\WsdlPackage;
use App\Security\Voter\ProjectVoter;

abstract class AbstractProjectController extends AbstractController
{
    use Traits\Controller;
    /**
     * @var Wsdl
     */
    private $wsdl;
    /**
     * @var WsdlVersion
     */
    private $wsdlVersion;
    /**
     * @var WsdlPackage
     */
    private $wsdlPackage;
    /**
     * @var string
     */
    const DOMAIN_ADMIN = 'admin';
    /**
     * @var string
     */
    const DOMAIN_PUBLIC = 'public';
    /**
     * @var array
     */
    private const DOMAINS = [
        self::DOMAIN_ADMIN,
        self::DOMAIN_PUBLIC,
    ];

    /**
     * @throws InvalidArgumentException
     *
     * @return string
     */
    final public function domain()
    {
        $domain = $this->getDomain();
        if (!in_array($domain, self::DOMAINS, true)) {
            throw new InvalidArgumentException(sprintf('domain %s is invalid', $domain));
        }

        return $domain;
    }

    /**
     * MUST return the controller domain (public, admin).
     *
     * @return string
     */
    abstract protected function getDomain();

    /**
     * @param string $route         The name of the route
     * @param array  $args
     * @param int    $referenceType The type of reference (one of the constants in UrlGeneratorInterface)
     *
     * @return string
     */
    public function getUrl($route, array $args = [], $referenceType = UrlGeneratorInterface::ABSOLUTE_URL)
    {
        return $this->generateUrl(sprintf('%s_%s', $this->domain(), $route), $args, $referenceType);
    }

    /**
     * {@inheritdoc}
     *
     * @see \Symfony\Bundle\FrameworkBundle\Controller\AbstractController::isGranted()
     */
    public function isGranted($attributes, $object = null): bool
    {
        return parent::isGranted($attributes, isset($object) ? $object : $this);
    }

    /**
     * @param Request     $request
     * @param Wsdl        $wsdl
     * @param WsdlVersion $version
     * @param WsdlPackage $package
     * @param string      $dirname
     * @param string      $filename
     * @param array       $args
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    protected function renderProject(Request $request, Wsdl $wsdl, WsdlVersion $version = null, WsdlPackage $package = null, $dirname = '', $filename = '', array $args = [])
    {
        $wsdlPackageFile = $this->getWsdlPackageFile($package);
        $file = null;
        if (!empty($filename)) {
            $file = $wsdlPackageFile->getFile($wsdlPackageFile->getFilePath($filename));
        }

        return $this->setWsdl($wsdl)->setWsdlVersion($version)->setWsdlPackage($package)->render('Project/view_project.html.twig', array_merge([
            'entity' => $wsdl,
            'entityVersion' => $version,
            'entityPackage' => $package,
            'entityPackageFile' => $wsdlPackageFile,
            'dirname' => $dirname,
            'filename' => $filename,
            'file' => $file,
            'tab' => 'sources',
            'isDir' => empty($filename),
            'isFile' => !empty($filename),
        ], $args));
    }

    /**
     * @return Wsdl $wsdl
     */
    public function getWsdl()
    {
        return $this->wsdl;
    }

    /**
     * @param Wsdl $wsdl
     *
     * @return AbstractProjectController
     */
    public function setWsdl(Wsdl $wsdl = null)
    {
        $this->wsdl = $wsdl;

        return $this;
    }

    /**
     * @return WsdlVersion $wsdlVersion
     */
    public function getWsdlVersion()
    {
        return $this->wsdlVersion;
    }

    /**
     * @param WsdlVersion $wsdlVersion
     *
     * @return AbstractProjectController
     */
    public function setWsdlVersion(WsdlVersion $wsdlVersion = null)
    {
        $this->wsdlVersion = $wsdlVersion;

        return $this;
    }

    /**
     * @return WsdlPackage $wsdlPackage
     */
    public function getWsdlPackage()
    {
        return $this->wsdlPackage;
    }

    /**
     * @param WsdlPackage $wsdlPackage
     *
     * @return AbstractProjectController
     */
    public function setWsdlPackage(WsdlPackage $wsdlPackage = null)
    {
        $this->wsdlPackage = $wsdlPackage;

        return $this;
    }

    /**
     * @param Wsdl $wsdl
     * @param bool $denyAccessException
     *
     * @return bool
     */
    public function canAccessPrivateProject(Wsdl $wsdl, $denyAccessException = false)
    {
        if ($denyAccessException) {
            $this->denyAccessUnlessGranted(ProjectVoter::ACCESS_PRIVATE_PROJECT, $wsdl);
        }

        return $this->isGranted(ProjectVoter::ACCESS_PRIVATE_PROJECT, $wsdl);
    }
}
