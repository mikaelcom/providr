<?php

namespace UserBundle\Form\Type;

use FOS\UserBundle\Form\Type\RegistrationFormType as BaseRegistrationFormType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;

class RegistrationFormType extends BaseRegistrationFormType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('email', EmailType::class, [
            'label' => 'form.email',
            'translation_domain' => 'FOSUserBundle',
            'error_bubbling' => true,
        ])->add('username', null, [
            'label' => 'form.username',
            'translation_domain' => 'FOSUserBundle',
            'error_bubbling' => true,
            'attr' => [
                'pattern' => '[a-zA-Z0-9_\-]*',
            ],
        ])->add('plainPassword', RepeatedType::class, [
            'type' => PasswordType::class,
            'error_bubbling' => true,
            'options' => [
                'translation_domain' => 'FOSUserBundle',
            ],
            'first_options' => [
                'label' => 'form.password',
            ],
            'second_options' => [
                'label' => 'form.password_confirmation',
            ],
            'invalid_message' => 'fos_user.password.mismatch',
        ]);
    }
}
