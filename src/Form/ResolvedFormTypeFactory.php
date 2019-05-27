<?php

declare(strict_types=1);

namespace App\Form;

use Symfony\Component\Form\ResolvedFormTypeFactoryInterface;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Component\Form\ResolvedFormTypeInterface;

class ResolvedFormTypeFactory implements ResolvedFormTypeFactoryInterface
{
    /**
     * @var ResolvedFormTypeFactoryInterface
     */
    private $decorated;

    public function __construct(ResolvedFormTypeFactoryInterface $decorated)
    {
        $this->decorated = $decorated;
    }

    /**
     * {@inheritdoc}
     */
    public function createResolvedType(FormTypeInterface $type, array $typeExtensions, ResolvedFormTypeInterface $parent = null)
    {
        return new ResolvedFormType($type, $typeExtensions, $parent);
    }

    public function __call($name, $arguments)
    {
        return call_user_func_array([
            $this->decorated,
            $name,
        ], $arguments);
    }
}
