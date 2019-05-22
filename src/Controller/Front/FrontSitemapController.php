<?php

namespace App\Controller\Front;

use App\Sitemap\Generator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;


/**
 * @Route("sitemap.xml", name="sitemap", defaults={"_format"="xml"})
 */
class FrontSitemapController extends AbstractController
{
    /**
     * @var Generator
     */
    protected $generator;

    public function __construct(Generator $generator)
    {
        $this->generator = $generator;
    }

    public function __invoke(Request $request)
    {
        return $this->render('Public/Pages/sitemap.xml.twig', [
            'urlSet' => $this->generator->getUrls(),
        ]);
    }
}
