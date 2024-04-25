<?php

namespace Axioma\SettingsBundle\DependencyInjection;

use Axioma\SettingsBundle\Admin\Extension\SettingsAdminORMExtension;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;

/**
 * This is the class that loads and manages your bundle configuration
 *
 * To learn more see {@link http://symfony.com/doc/current/cookbook/bundles/extension.html}
 */
class SettingsExtension extends Extension
{
    public const ALIAS = 'axioma_settings_admin';
    private array $config;

    /**
     * {@inheritDoc}
     */
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $this->config = $this->processConfiguration($configuration, $configs);

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__.'/../config'));
        $loader->load('services.yml');

        $container
            ->register(
                'axioma.settings.admin.extension.orm',
                SettingsAdminORMExtension::class
            )
            ->addTag('sonata.admin.extension', array('target' => 'axioma.settings.admin.settings'))
            ->setPublic(false);
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    public function getAlias(): string
    {
        return self::ALIAS;
    }
}
