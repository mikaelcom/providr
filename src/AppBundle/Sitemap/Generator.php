<?php

namespace AppBundle\Sitemap;

use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\WsdlVersion;
use AppBundle\Entity\WsdlPackage;
use AppBundle\Entity\User;

class Generator
{
    /**
     * @var Container
     */
    protected $container;
    /**
     * @var UrlSet
     */
    protected $urlSet;
    /**
     * @param Container $container
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
        $this->urlSet = new UrlSet();
    }
    /**
     * @return UrlSet
     */
    public function getUrls()
    {
        $this->defineDefaultUrls()->defineUsersUrls()->defineProjectsUrls();
        return $this->urlSet;
    }
    /**
     * Defines default urls
     * @return \AppBundle\Sitemap\Generator
     */
    protected function defineDefaultUrls()
    {
        $this->addUrl('homepage', [], null, Url::FREQUENCY_MONTHLY, Url::HIGH_PRIORITY);
        $this->addUrl('explore_homepage', [], null, Url::FREQUENCY_DAILY, Url::HIGH_PRIORITY);
        $this->addUrl('terms_homepage');
        $this->addUrl('privacy_homepage');
        return $this;
    }
    protected function defineProjectsUrls()
    {
        $wsdls = $this->container->get('doctrine')->getRepository('AppBundle:Wsdl')->findPublicProjects();
        foreach ($wsdls as $wsdl) {
            $this->subDefineWsdlUrls($wsdl);
        }
        return $this;
    }
    protected function defineUsersUrls()
    {
        $users = $this->container->get('doctrine')->getRepository('AppBundle:User')->findActiveUsers();
        foreach ($users as $user) {
            $this->subDefineUserUrls($user);
        }
        return $this;
    }
    protected function subDefineWsdlUrls(Wsdl $wsdl)
    {
        $this->addUrl('public_view_project', [
            'id' => $wsdl->getId(),
        ], $wsdl->getUpdatedAt());
        foreach ($wsdl->getVersions() as $version) {
            $this->subDefineWsdlVersionUrls($wsdl->getId(), $version);
        }
    }
    protected function subDefineWsdlVersionUrls($wsdlId, WsdlVersion $version)
    {
        $this->addUrl('public_view_project_version', [
            'id' => $wsdlId,
            'versionId' => $version->getId(),
        ], $version->getUpdatedAt());
        foreach ($version->getPackages() as $package) {
            $this->subDefineWsdlPackageUrls($wsdlId, $version->getId(), $package);
        }
    }
    protected function subDefineWsdlPackageUrls($wsdlId, $versionId, WsdlPackage $package)
    {
        $this->addUrl('public_view_project_package', [
            'id' => $wsdlId,
            'versionId' => $versionId,
            'packageId' => $package->getId(),
        ], $package->getUpdatedAt());
    }
    protected function subDefineUserUrls(User $user)
    {
        $this->addUrl('public_view_user_profile', [
            'id' => $user->getId(),
        ]);
    }
    /**
     * @param string $route
     * @param array $params
     * @return void
     */
    protected function addUrl($route, array $params = [], \DateTime $lastmod = null, $changefreq = null, $priority = null)
    {
        return $this->urlSet->append(new Url($this->container->get('router')->generate($route, $params, UrlGeneratorInterface::ABSOLUTE_URL), $lastmod, $changefreq, $priority));
    }
}
