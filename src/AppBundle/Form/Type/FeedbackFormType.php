<?php

namespace AppBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;

class FeedbackFormType extends AbstractType
{
    /**
     * {@inheritDoc}
     * @see \Symfony\Component\Form\AbstractType::buildForm()
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('subject', TextType::class, [
            'label_format' => 'feedback.subject.title',
            'attr' => [
                'placeholder' => 'feedback.subject.placeholder',
                'class' => 'form-control',
            ],
            'error_bubbling' => true,
        ])->add('comment', TextareaType::class, [
            'error_bubbling' => true,
            'label_format' => 'feedback.comment.title',
            'attr' => [
                'rows' => 5,
                'placeholder' => 'feedback.comment.placeholder',
                'class' => 'form-control',
            ],
        ])->add('submit', SubmitType::class, [
            'label_format' => 'feedback.submit.title',
            'attr' => [
                'class' => 'btn btn-primary',
            ],
        ])->add('cancel', ResetType::class, [
            'label_format' => 'feedback.cancel.title',
            'attr' => [
                'class' => 'btn btn-white',
            ],
        ]);
    }
}
