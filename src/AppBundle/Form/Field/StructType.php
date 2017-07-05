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
        parent::buildView($view, $form, $options);
        $view->vars['_ctrl'] = $options['_ctrl'];
        $view->vars['struct_type'] = $options['struct_type'];
        $view->vars['uniqid'] = uniqid('uniqid_' . md5($options['struct_type']) . '___unicity___');
        $view->vars['struct_file'] = $options['struct_file'];
    }
    public function configureOptions(OptionsResolver $resolver)
    {
        parent::configureOptions($resolver);
        $resolver->setDefaults(array(
            '_ctrl' => null,
            'struct_type' => '',
            'struct_file' => '',
        ));
    }
    public function getParent()
    {
        return TextType::class;
    }
}
