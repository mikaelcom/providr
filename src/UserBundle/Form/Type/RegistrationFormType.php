<?php

namespace UserBundle\Form\Type;

use FOS\UserBundle\Form\Type\RegistrationFormType as BaseRegistrationFormType;
use Symfony\Component\Form\FormBuilderInterface;
use FOS\UserBundle\Util\LegacyFormHelper;

class RegistrationFormType extends BaseRegistrationFormType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('email', LegacyFormHelper::getType('Symfony\Component\Form\Extension\Core\Type\EmailType'), array(
            'label' => 'form.email',
            'translation_domain' => 'FOSUserBundle',
            'error_bubbling' => true
        ))->add('username', null, array(
            'label' => 'form.username',
            'translation_domain' => 'FOSUserBundle',
            'error_bubbling' => true,
            'attr' => array(
                'pattern' => '[a-zA-Z0-9_\-]*'
            )
        ))->add('plainPassword', LegacyFormHelper::getType('Symfony\Component\Form\Extension\Core\Type\RepeatedType'), array(
            'type' => LegacyFormHelper::getType('Symfony\Component\Form\Extension\Core\Type\PasswordType'),
            'error_bubbling' => true,
            'options' => array(
                'translation_domain' => 'FOSUserBundle'
            ),
            'first_options' => array(
                'label' => 'form.password'
            ),
            'second_options' => array(
                'label' => 'form.password_confirmation'
            ),
            'invalid_message' => 'fos_user.password.mismatch'
        ));
    }
}