<?php

declare(strict_types=1);

namespace Octopush\Bundle\SMSBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('octopush_sms');

        $treeBuilder->getRootNode()
            ->children()
                ->scalarNode('user_login')->isRequired()->cannotBeEmpty()->end()
                ->scalarNode('api_key')->isRequired()->cannotBeEmpty()->end()
                ->variableNode('http_options')
                    ->info('Guzzle request options passed to the client (timeout, proxy, verify...).')
                    ->defaultValue([])
                    ->validate()
                        ->ifTrue(static fn ($value): bool => !\is_array($value))
                        ->thenInvalid('http_options must be an array of Guzzle request options.')
                    ->end()
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
