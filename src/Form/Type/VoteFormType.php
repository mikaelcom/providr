<?php

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;

class VoteFormType extends AbstractType
{
    /**
     * {@inheritdoc}
     *
     * @see \Symfony\Component\Form\AbstractType::buildForm()
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('type', HiddenType::class, [
            'error_bubbling' => true,
        ])->add('value', HiddenType::class, [
            'error_bubbling' => true,
        ])->add('email', EmailType::class, [
            'label' => 'vote.email',
            'attr' => [
                'class' => 'form-control',
                'placeholder' => 'vote.email.placeholder',
            ],
            'error_bubbling' => true,
        ]);
    }
}
