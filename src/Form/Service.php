<?php

namespace App\Form;

use App\Form\Type\FeedbackFormType;
use Symfony\Component\Form\FormFactory;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\RequestStack;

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
     * @param FormFactory $formFactory
     */
    public function __construct(
        RequestStack $request,
        FormFactoryInterface $formFactory
    ) {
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
