<?php

namespace AppBundle\Form\Field;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class StructType extends AbstractType
{
    public function getParent()
    {
        return TextType::class;
    }
}
