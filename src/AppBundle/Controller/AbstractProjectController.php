<?php
namespace AppBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\WsdlPackage;

abstract class AbstractProjectController extends Controller
{
    use Traits\Controller;
    /**
     * @var Wsdl $wsdl
     */
    private $wsdl;
    /**
     * @var WsdlVersion $wsdlVersion
     */
    private $wsdlVersion;
    /**
     * @var WsdlPackage $wsdlPackage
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
    private static $domains = array(
        'admin',
        'public'
    );
    /**
     * MUST return the controller domain (public, admin)
     * @return string
     */
    abstract protected function getDomain();
    /**
     * @throws \InvalidaArgumentException
     * @return string
     */
    final public function domain()
    {
        $domain = $this->getDomain();
        if (!in_array($domain, self::$domains, true)) {
            throw new \InvalidArgumentException(sprintf('domain %s is invalid', $domain));
        }
        return $domain;
    }
    /**
     * @param string $route         The name of the route
     * @param mixed  $parameters    An array of parameters
     * @param int    $referenceType The type of reference (one of the constants in UrlGeneratorInterface)
     * @return string
     */
    public function getUrl($route, array $args = array(), $referenceType = UrlGeneratorInterface::ABSOLUTE_URL)
    {
        return $this->generateUrl(sprintf('%s_%s', $this->domain(), $route), $args, $referenceType);
    }
    /**
     * @param Request $request
     * @param Wsdl $wsdl
     * @param WsdlVersion $version
     * @param WsdlPackage $package
     * @param string $dirname
     * @param string $filename
     */
    protected function renderProject(Request $request, Wsdl $wsdl, WsdlVersion $version = null, WsdlPackage $package = null, $dirname = '', $filename = '', array $args = array())
    {
        $wsdlPackageFile = $this->getWsdlPackageFile();
        $file = null;
        if (isset($package)) {
            $wsdlPackageFile->setPackage($package);
            if (!empty($filename)) {
                $file = $wsdlPackageFile->getFile($wsdlPackageFile->getFilePath($filename));
            }
        }
        return $this->render(sprintf('AppBundle:%s:Project/view_project.html.twig', ucfirst($this->domain())), array_merge(array(
            'entity' => $wsdl,
            'entityVersion' => $version,
            'entityPackage' => $package,
            'entityPackageFile' => $wsdlPackageFile,
            'dirname' => $dirname,
            'filename' => $filename,
            'file' => $file,
            'tab' => 'sources',
            'isDir' => empty($filename),
            'isFile' => !empty($filename)
        ), $args));
    }
    /**
     * @return the $wsdl
     */
    public function getWsdl()
    {
        return $this->wsdl;
    }
    /**
     * @param Wsdl $wsdl
     * @return AbstractProjectController
     */
    public function setWsdl($wsdl)
    {
        $this->wsdl = $wsdl;
        return $this;
    }
    /**
     * @return the $wsdlVersion
     */
    public function getWsdlVersion()
    {
        return $this->wsdlVersion;
    }
    /**
     * @param WsdlVersion $wsdlVersion
     * @return AbstractProjectController
     */
    public function setWsdlVersion($wsdlVersion)
    {
        $this->wsdlVersion = $wsdlVersion;
        return $this;
    }
    /**
     * @return the $wsdlPackage
     */
    public function getWsdlPackage()
    {
        return $this->wsdlPackage;
    }
    /**
     * @param WsdlPackage $wsdlPackage
     * @return AbstractProjectController
     */
    public function setWsdlPackage($wsdlPackage)
    {
        $this->wsdlPackage = $wsdlPackage;
        return $this;
    }
}
