<?php

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FeedbackFormType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'feedback_type' => '',
        ]);
    }

    /**
     * {@inheritdoc}
     *
     * @see \Symfony\Component\Form\AbstractType::buildForm()
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('subject', TextType::class, [
            'label_format' => sprintf('%s.subject.title', $options['feedback_type']),
            'attr' => [
                'placeholder' => sprintf('%s.subject.placeholder', $options['feedback_type']),
                'class' => 'form-control',
            ],
            'error_bubbling' => true,
        ])->add('comment', TextareaType::class, [
            'error_bubbling' => true,
            'label_format' => sprintf('%s.comment.title', $options['feedback_type']),
            'attr' => [
                'rows' => 5,
                'placeholder' => sprintf('%s.comment.placeholder', $options['feedback_type']),
                'class' => 'form-control',
            ],
        ])->add('submit', SubmitType::class, [
            'label_format' => sprintf('%s.submit.title', $options['feedback_type']),
            'attr' => [
                'class' => 'btn btn-primary',
            ],
        ])->add('cancel', ResetType::class, [
            'label_format' => sprintf('%s.cancel.title', $options['feedback_type']),
            'attr' => [
                'class' => 'btn btn-white',
            ],
        ])->add('type', HiddenType::class, [
            'data' => $options['feedback_type'],
            'attr' => [
                'id' => 'feedback-type',
            ],
        ]);
    }
}
