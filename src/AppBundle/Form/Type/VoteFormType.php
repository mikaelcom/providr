<?php

namespace AppBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;

class VoteFormType extends AbstractType
{
    /**
     * {@inheritDoc}
     * @see \Symfony\Component\Form\AbstractType::buildForm()
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('type', HiddenType::class, array(
            'error_bubbling' => true,
        ))->add('value', HiddenType::class, array(
            'error_bubbling' => true,
        ))->add('email', EmailType::class, array(
            'label' => 'vote.email',
            'attr' => array(
                'class' => 'form-control',
                'placeholder' => 'vote.email.placeholder',
            ),
            'error_bubbling' => true,
        ));
    }
}
