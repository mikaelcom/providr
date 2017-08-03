<?php

namespace AppBundle\DependencyInjection\Compiler;

use AppBundle\Elastic\Client;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;

class AppCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container)
    {
        $definition = $container->getDefinition('fos_elastica.client.default');
        $definition->setClass(Client::class);
    }
}

