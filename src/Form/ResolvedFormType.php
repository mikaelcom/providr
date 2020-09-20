<?php

declare(strict_types=1);

namespace App\Form;

use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\Form\ButtonTypeInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\ResolvedFormType as BaseResolvedFormType;
use Symfony\Component\Form\SubmitButtonTypeInterface;

class ResolvedFormType extends BaseResolvedFormType
{
    public function newBuilder($name, $dataClass, FormFactoryInterface $factory, array $options)
    {
        if ($this->getInnerType() instanceof ButtonTypeInterface || $this->getInnerType() instanceof SubmitButtonTypeInterface) {
            return parent::newBuilder($name, $dataClass, $factory, $options);
        }

        return new FormBuilder($name, $dataClass, new EventDispatcher(), $factory, $options);
    }
}
