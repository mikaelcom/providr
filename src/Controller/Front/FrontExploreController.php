<?php

namespace App\Controller\Front;

use App\Entity\ExploreSearchForm;
use Symfony\Component\Form\Extension\Core\Type\ResetType;
use Symfony\Component\Form\Extension\Core\Type\SearchType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class FrontExploreController extends AbstractFrontController
{
    const LIMIT = 10;

    public static function getBodyCssClass()
    {
        return 'landing-page no-header-image';
    }

    /**
     * @Route("/explore", name="explore_homepage", methods={"GET","POST"})
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Exception
     */
    public function exploreAction(Request $request)
    {
        $searchForm = $this->getSearchForm($request);
        $searchData = null;
        if ($searchForm->isSubmitted()) {
            $searchData = $searchForm->getData();
        }

        return $this->render('Public/Pages/explore.html.twig', [
            'search_form' => $searchForm->createView(),
            'pagination' => $this->paginator->paginate($this->getWsdlRepository()->getPublicProjectsQuery($searchData), $request->query->getInt('p', 1), self::LIMIT),
        ]);
    }

    /**
     * @return FormInterface
     */
    protected function getSearchForm(Request $request)
    {
        $form = $this->createFormBuilder(new ExploreSearchForm(), [
            'action' => $this->generateUrl('explore_homepage', [], UrlGeneratorInterface::ABSOLUTE_URL),
            'method' => 'get',
            'csrf_protection' => false,
            'attr' => [
                'class' => 'explore-search-form',
            ],
        ])
            ->add('name', SearchType::class, [
            'label' => false,
            'required' => false,
            'error_bubbling' => true,
            'attr' => [
                'class' => 'form-control',
                'placeholder' => 'explore.search.name',
            ],
        ])
            ->add('submit', SubmitType::class, [
            'label' => 'explore.search.submit',
            'attr' => [
                'class' => 'btn btn-w-m btn-primary',
                'name' => '',
            ],
        ])
            ->add('reset', ResetType::class, [
            'label' => 'explore.search.reset',
            'attr' => [
                'class' => 'btn btn-w-m btn-default clear-and-submit pull-left',
                'name' => '',
            ],
        ])
            ->getForm()
            ->handleRequest($request);

        return $form;
    }
}
