<?php

namespace AppBundle\Form;

use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use AppBundle\ClassInspector\AbstractGeneratedStruct;
use AppBundle\ClassInspector\Property;
use AppBundle\Form\Field\StructType;
use AppBundle\Form\Field\StructAbstractType;

class FieldGenerator
{
    /**
     * @var AbstractGeneratedStruct $struct
     */
    private $struct;
    public function getStructFieldDefinition(AbstractGeneratedStruct $struct)
    {
        return $this->setStruct($struct)->getFieldOptions();
    }
    /**
     * @param AbstractGeneratedStruct $struct
     * @return FieldGenerator
     */
    protected function setStruct(AbstractGeneratedStruct $struct)
    {
        $this->struct = $struct;
        return $this;
    }
    /**
     * @return string
     */
    protected function getFieldType()
    {
        $fieldType = TextType::class;
        if (stripos($this->struct->getType(), 'password') !== false) {
            $fieldType = PasswordType::class;
        } elseif ($this->struct->isArrayOfValues()) {
            $fieldType = CollectionType::class;
        } elseif ($this->struct->isAbstractClass()) {
            $fieldType = StructAbstractType::class;
        } elseif ($this->struct->isStructClass() || $this->struct->isArrayClass()) {
            $fieldType = StructType::class;
        } elseif ($this->struct instanceof Property && $this->struct->isValueAnEnumerationValue()) {
            $fieldType = ChoiceType::class;
        } else {
            switch ($this->struct->getType()) {
                case 'float':
                    return NumberType::class;
                    break;
                case 'int':
                    return NumberType::class;
                    break;
            }
        }
        return $fieldType;
    }
    /**
     * @return mixed[]
     */
    protected function getFieldOptions()
    {
        $options = [];
        return $options;
    }
}
