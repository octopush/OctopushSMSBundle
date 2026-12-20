<?php

declare(strict_types=1);

namespace Octopush\Bundle\SMSBundle\Tests\DependencyInjection;

use Octopush\Bundle\SMSBundle\DependencyInjection\OctopushSMSExtension;
use Octopush\Client;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class OctopushSMSExtensionTest extends TestCase
{
    private function container(array $config): ContainerBuilder
    {
        $container = new ContainerBuilder();
        (new OctopushSMSExtension())->load([$config], $container);
        $container->compile();

        return $container;
    }

    public function testTheClientServiceIsAnOctopushClient(): void
    {
        $container = $this->container(['user_login' => 'login@example.com', 'api_key' => 'secret-key']);

        $client = $container->get('octopush_sms.api.client');

        self::assertInstanceOf(Client::class, $client);
        self::assertSame('login@example.com', $container->getParameter('octopush_sms.user_login'));
        self::assertSame([], $container->getDefinition('octopush_sms.api.client')->getArgument(2));
    }

    public function testTheClientCanBeAutowiredByItsClass(): void
    {
        $container = new ContainerBuilder();
        (new OctopushSMSExtension())->load([['user_login' => 'l', 'api_key' => 'k']], $container);

        self::assertSame('octopush_sms.api.client', (string) $container->getAlias(Client::class));
    }

    public function testHttpOptionsArePassedToTheClient(): void
    {
        $container = $this->container(['user_login' => 'l', 'api_key' => 'k', 'http_options' => ['timeout' => 10]]);

        self::assertSame(['timeout' => 10], $container->getDefinition('octopush_sms.api.client')->getArgument(2));
        self::assertInstanceOf(Client::class, $container->get('octopush_sms.api.client'));
    }

    public function testTheApiKeyIsRequired(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->container(['user_login' => 'login@example.com']);
    }

    public function testHttpOptionsMustBeAnArray(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->container(['user_login' => 'l', 'api_key' => 'k', 'http_options' => 'timeout=10']);
    }
}
