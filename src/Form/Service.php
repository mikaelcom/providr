<?php

namespace App\Form;

use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Form\FormFactory;
use App\Form\Type\FeedbackFormType;
use Symfony\Component\Form\FormView;

class Service
{
    /**
     * @var RequestStack
     */
    protected $request;

    /**
     * @var FormFactoryInterface
     */
    protected $formFactory;

    /**
     * @param RequestStack $request
     * @param FormFactory  $formFactory
     */
    public function __construct(
        RequestStack $request,
        FormFactoryInterface $formFactory
    )
    {
        $this->request = $request;
        $this->formFactory = $formFactory;
    }

    /**
     * @param mixed $data
     *
     * @return FormView
     */
    public function getSupportForm($data = null)
    {
        return $this->formFactory->create(FeedbackFormType::class, $data, [
            'feedback_type' => 'support',
        ])->createView();
    }

    /**
     * @param mixed $data
     *
     * @return FormView
     */
    public function getFeedbackForm($data = null)
    {
        return $this->formFactory->create(FeedbackFormType::class, $data, [
            'feedback_type' => 'feedback',
        ])->createView();
    }
}
