<?php

namespace App\DependencyInjection\Compiler;

use App\Elastic\Client;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class AppCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container)
    {
        $definition = $container->getDefinition('fos_elastica.client.default');
        $definition->setClass(Client::class);
    }
}
