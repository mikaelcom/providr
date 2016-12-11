<?php
namespace AppBundle\Controller\Front;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Method;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\FormInterface;
use AppBundle\Entity\ExploreSearchForm;
use Symfony\Component\Form\Extension\Core\Type\SearchType;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;

/**
 * @Method({"GET","POST"})
 */
class FrontExploreController extends AbstractFrontController
{
    const LIMIT = 10;
    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }
    /**
     * @Route("/explore", name="explore_homepage")
     */
    public function exploreAction(Request $request)
    {
        $searchForm = $this->getSearchForm($request);
        $searchData = null;
        if ($searchForm->isSubmitted()) {
            $searchData = $searchForm->getData();
        }
        return $this->render('AppBundle:Public:Pages/explore.html.twig', array(
            'search_form' => $searchForm->createView(),
            'pagination' => $this->get('knp_paginator')
                ->paginate($this->getWsdlRepository()
                ->getPublicProjectsQuery($searchData), $request->query->getInt('p', 1), self::LIMIT)
        ));
    }
    /**
     * @param Request $request
     * @return FormInterface
     */
    protected function getSearchForm(Request $request)
    {
        $form = $this->createFormBuilder(new ExploreSearchForm(), array(
            'action' => $this->generateUrl('explore_homepage', array(), UrlGeneratorInterface::ABSOLUTE_URL),
            'method' => 'get',
            'csrf_protection' => false,
            'attr' => array(
                'class' => 'explore-search-form'
            )
        ))
            ->add('name', SearchType::class, array(
            'label' => false,
            'required' => false,
            'error_bubbling' => true,
            'attr' => array(
                'class' => 'form-control',
                'placeholder' => 'explore.search.name'
            )
        ))
            ->add('submit', SubmitType::class, array(
            'label' => 'explore.search.submit',
            'attr' => array(
                'class' => 'btn btn-w-m btn-primary',
                'name' => ''
            )
        ))
            ->add('reset', ResetType::class, array(
            'label' => 'explore.search.reset',
            'attr' => array(
                'class' => 'btn btn-w-m btn-default clear-and-submit',
                'name' => ''
            )
        ))
            ->getForm()
            ->handleRequest($request);
        return $form;
    }
}
