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
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilder;

class StructFieldGenerator
{
    /**
     * @param FormBuilder $form
     * @param AbstractGeneratedStruct $struct
     */
    public function addStructToForm(FormBuilder $form, AbstractGeneratedStruct $struct)
    {
        $form->add($struct->getName(), $this->getFieldType($struct), $this->getFieldOptions($struct));
    }
    /**
     * @param AbstractGeneratedStruct $struct
     * @return string
     */
    protected function getFieldType(AbstractGeneratedStruct $struct)
    {
        $fieldType = TextType::class;
        if (stripos($struct->getType(), 'password') !== false) {
            $fieldType = PasswordType::class;
        } elseif ($struct->isArrayOfValues()) {
            $fieldType = CollectionType::class;
        } elseif ($struct->isAbstractClass()) {
            $fieldType = StructAbstractType::class;
        } elseif ($struct->isStructClass() || $struct->isArrayClass()) {
            $fieldType = StructType::class;
        } elseif ($struct instanceof Property && $struct->isValueAnEnumerationValue()) {
            $fieldType = ChoiceType::class;
        } else {
            switch ($struct->getType()) {
                case 'float':
                case 'int':
                    $fieldType = NumberType::class;
                    break;
                case 'bool':
                case 'boolean':
                    $fieldType = CheckboxType::class;
                    break;
            }
        }
        return $fieldType;
    }
    /**
     * @param AbstractGeneratedStruct $struct
     * @return mixed[]
     */
    protected function getFieldOptions(AbstractGeneratedStruct $struct)
    {
        $options = self::getDefaultOptions($struct);
        if (stripos($struct->getType(), 'password') !== false) {
            // to do
        } elseif ($struct->isArrayOfValues()) {
            // to do
        } elseif ($struct->isAbstractClass()) {
            // to do
        } elseif ($struct->isStructClass() || $struct->isArrayClass()) {
            // to do
        } elseif ($struct instanceof Property && $struct->isValueAnEnumerationValue()) {
            // to do
        } else {
            // to do
        }
        return $options;
    }
    /**
     * @param AbstractGeneratedStruct $struct
     * @return mixed[]
     */
    private static function getDefaultOptions(AbstractGeneratedStruct $struct)
    {
        return [
            'attr' => [
                'placeholder' => $struct->getType(),
                'title' => $struct->getType()
            ],
            'label' => $struct->getName(),
            'required' => $struct->isRequired(),
            'error_bubbling' => true,
            'data' => $struct->getDefaultValue()
        ];
    }
}
