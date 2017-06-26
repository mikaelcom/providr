<?php

namespace AppBundle\Form\Field;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\FormView;
use Symfony\Component\Form\FormInterface;

class StructType extends AbstractType
{
    public function buildView(FormView $view, FormInterface $form, array $options)
    {
        $view->vars['struct_type'] = $options['struct_type'];
        $view->vars['_ctrl'] = $options['_ctrl'];
        $view->vars['struct_file'] = $options['struct_file'];
    }
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'struct_type' => '',
            '_ctrl' => null,
            'struct_file' => '',
        ));
    }
    public function getParent()
    {
        return TextType::class;
    }
}
