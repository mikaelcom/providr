<?php

namespace AppBundle\Form;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Form\FormFactory;
use AppBundle\Form\Type\FeedbackFormType;
use Symfony\Component\Form\FormView;

class Service
{
    /**
     * @var RequestStack $request
     */
    protected $request;
    /**
     * @var FormFactory $formFactory
     */
    protected $formFactory;
    /**
     * @param RequestStack $request
     * @param FormFactory $formFactory
     */
    public function __construct(RequestStack $request, FormFactory $formFactory)
    {
        $this->request = $request;
        $this->formFactory = $formFactory;
    }
    /**
     * @param mixed $data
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
     * @return FormView
     */
    public function getFeedbackForm($data = null)
    {
        return $this->formFactory->create(FeedbackFormType::class, $data, [
            'feedback_type' => 'feedback',
        ])->createView();
    }
}
