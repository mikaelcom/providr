<?php

namespace App\DependencyInjection\Compiler;

use App\Elastic\Client;
use App\Form\ResolvedFormTypeFactory;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Reference;

class AppCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container)
    {
        $definition = $container->getDefinition('fos_elastica.client.default');
        $definition->setClass(Client::class);

        if (false && $container->findDefinition('form.resolved_type_factory')->getArgument(0)) {
            $container->findDefinition('form.resolved_type_factory')->replaceArgument(0, new Reference(ResolvedFormTypeFactory::class));
        }
    }
}
