<?php

declare(strict_types=1);

namespace Octopush\Bundle\SMSBundle\DependencyInjection;

use Octopush\Client;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;

class OctopushSMSExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $config = $this->processConfiguration(new Configuration(), $configs);

        $container->setParameter('octopush_sms.user_login', $config['user_login']);
        $container->setParameter('octopush_sms.api_key', $config['api_key']);

        $container->setDefinition('octopush_sms.api.client', (new Definition(Client::class))
            ->setArguments([
                '%octopush_sms.user_login%',
                '%octopush_sms.api_key%',
                $config['http_options'],
            ])
            ->setPublic(true));

        $container->setAlias(Client::class, 'octopush_sms.api.client');
    }
}
