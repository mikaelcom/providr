<?php

namespace AppBundle\Form;

use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilder;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use AppBundle\ClassInspector\AbstractGeneratedStruct;
use AppBundle\ClassInspector\Property;
use AppBundle\Form\Field\StructType;
use AppBundle\Form\Field\StructAbstractType;
use Symfony\Component\Form\Form;

class StructFieldGenerator
{
    /**
     * @param FormBuilder $form
     * @param AbstractGeneratedStruct $struct
     * @param Controller $controller
     */
    public function addStructToForm(FormBuilder $form, AbstractGeneratedStruct $struct, Controller $controller)
    {
        $form->add($struct->getName(), $this->getFieldType($struct), $this->getFieldOptions($struct, $controller));
    }
    /**
     * @param AbstractGeneratedStruct $struct
     * @return string
     */
    protected function getFieldType(AbstractGeneratedStruct $struct, $useBasicType = false)
    {
        $fieldType = TextType::class;
        if ($struct->isArrayOfValues() && !$useBasicType) {
            $fieldType = CollectionType::class;
        } elseif (stripos($struct->getType(), 'password') !== false || stripos($struct->getName(), 'password') !== false) {
            $fieldType = PasswordType::class;
        } elseif ($struct->isAbstractClass()) {
            $fieldType = StructAbstractType::class;
        } elseif ($struct->isStructClass() || $struct->isArrayClass()) {
            $fieldType = StructType::class;
        } elseif (($struct instanceof Property && $struct->isValueAnEnumerationValue()) || $struct->isEnumClass()) {
            $fieldType = ChoiceType::class;
        } else {
            switch (str_replace('[]', '', $struct->getType())) {
                case 'float':
                    $fieldType = NumberType::class;
                    break;
                case 'int':
                    $fieldType = IntegerType::class;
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
     * @param Controller $controller
     * @return mixed[]
     */
    protected function getFieldOptions(AbstractGeneratedStruct $struct, Controller $controller, $useBasicType = false)
    {
        $options = self::getDefaultOptions($struct, $useBasicType);
        if ($struct->isArrayOfValues() && !$useBasicType) {
            $options['allow_add'] = true;
            $options['attr']['data-duplicable-field'] = 1;
            $options['label_attr'] = [
                'class' => 'hidden',
            ];
            $options['entry_type'] = $this->getFieldType($struct, true);
            $options['entry_options'] = $this->getFieldOptions($struct, $controller, true);
            unset($options['attr']['title'], $options['attr']['placeholder'], $options['label']);
        } elseif (stripos($struct->getType(), 'password') !== false || stripos($struct->getName(), 'password') !== false) {
            // to do
        } elseif ($struct->isAbstractClass()) {
            $options['_ctrl'] = $controller;
            $options['struct_type'] = self::getCleanedStructType($struct);
            $options['struct_file'] = $struct->getFileName();
            $options['choices'] = $struct->getChildrenClasses(true);
        } elseif ($struct->isStructClass() || $struct->isArrayClass()) {
            $options['_ctrl'] = $controller;
            $options['struct_type'] = self::getCleanedStructType($struct);
            $options['struct_file'] = $struct->getFileName();
        } elseif (($struct instanceof Property && $struct->isValueAnEnumerationValue()) || $struct->isEnumClass()) {
            $options['choices'] = $struct->getUsedEnumerationValues();
        } else {
            // to do
        }
        return $options;
    }
    /**
     * @param AbstractGeneratedStruct $struct
     * @return mixed[]
     */
    private static function getDefaultOptions(AbstractGeneratedStruct $struct, $useBasicType = false)
    {
        $defaultOptions = [
            'attr' => [
                'placeholder' => self::getCleanedStructType($struct),
                'title' => self::getCleanedStructType($struct),
            ],
            'label' => $struct->getName(),
            'required' => $struct->isRequired(),
            'error_bubbling' => true,
            'data' => $struct->getDefaultValue($useBasicType),
        ];
        $pattern = $struct->getPattern();
        if (!empty($pattern)) {
            $defaultOptions['attr']['placeholder'] .= sprintf(', pattern: %s', $pattern);
            $defaultOptions['attr']['title'] .= sprintf(', pattern: %s', $pattern);
            $defaultOptions['attr']['pattern'] = $pattern;
        }
        $minLength = $struct->getMinLength();
        if ($minLength > 0) {
            $defaultOptions['attr']['placeholder'] .= sprintf(', minlength: %s', $minLength);
            $defaultOptions['attr']['title'] .= sprintf(', minlength: %s', $minLength);
            $defaultOptions['attr']['minlength'] = $minLength;
            $defaultOptions['required'] = true;
        }
        $maxLength = $struct->getMaxLength();
        if ($maxLength > 0) {
            $defaultOptions['attr']['placeholder'] .= sprintf(', maxlength: %s', $maxLength);
            $defaultOptions['attr']['title'] .= sprintf(', maxlength: %s', $maxLength);
            $defaultOptions['attr']['maxlength'] = $maxLength;
            $defaultOptions['required'] = true;
        }
        $length = $struct->getLength();
        if ($length > 0) {
            $defaultOptions['attr']['placeholder'] .= sprintf(', length: %s', $length);
            $defaultOptions['attr']['title'] .= sprintf(', length: %s', $length);
            $defaultOptions['attr']['maxlength'] = $length;
            $defaultOptions['attr']['minlength'] = $length;
            $defaultOptions['required'] = true;
        }
        // label is dynamically set with angular with the remove link
        if ($useBasicType) {
            unset($defaultOptions['label']);
        }
        // checkboxes can't be required, they are valid checked or unchecked
        if ($struct->getType() === 'bool' || $struct->getType() === 'boolean') {
            $defaultOptions['required'] = false;
        }
        return $defaultOptions;
    }
    /**
     * @param AbstractGeneratedStruct $struct
     * @return string
     */
    private static function getCleanedStructType(AbstractGeneratedStruct $struct)
    {
        $type = $struct->getType();
        return (strpos($type, '\\') !== false ? '\\' : '') . ltrim(str_replace('[]', '', $type), '\\');
    }
}
