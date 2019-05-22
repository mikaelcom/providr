<?php

namespace App\Sitemap;

use DateTime;
use Doctrine\Common\Persistence\ManagerRegistry;
use Psr\Container\ContainerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use App\Entity\Wsdl;
use App\Entity\WsdlVersion;
use App\Entity\WsdlPackage;
use App\Entity\User;
use Symfony\Component\Routing\RouterInterface;

class Generator
{
    /**
     * @var RouterInterface
     */
    protected $router;

    /**
     * @var ManagerRegistry
     */
    protected $registry;

    /**
     * @var UrlSet
     */
    protected $urlSet;

    /**
     * @param ContainerInterface $container
     */
    public function __construct(
        RouterInterface $router,
        ManagerRegistry $registry
    )
    {
        $this->router = $router;
        $this->registry = $registry;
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
     * Defines default urls.
     *
     * @return Generator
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
        $wsdls = $this->registry->getRepository(Wsdl::class)->findPublicProjects();
        foreach ($wsdls as $wsdl) {
            $this->subDefineWsdlUrls($wsdl);
        }

        return $this;
    }

    protected function defineUsersUrls()
    {
        $users = $this->registry->getRepository(User::class)->findActiveUsers();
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
     * @param string        $route
     * @param array         $params
     * @param DateTime|null $lastmod
     * @param null          $changefreq
     * @param null          $priority
     */
    protected function addUrl($route, array $params = [], DateTime $lastmod = null, $changefreq = null, $priority = null)
    {
        return $this->urlSet->append(new Url($this->router->generate($route, $params, UrlGeneratorInterface::ABSOLUTE_URL), $lastmod, $changefreq, $priority));
    }
}
