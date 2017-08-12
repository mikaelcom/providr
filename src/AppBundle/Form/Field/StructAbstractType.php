<?php

namespace AppBundle\Form\Field;

use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class StructAbstractType extends StructType
{
    public function getParent()
    {
        return ChoiceType::class;
    }
}
