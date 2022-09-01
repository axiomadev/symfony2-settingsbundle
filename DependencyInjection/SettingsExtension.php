<?php

namespace Axioma\SettingsBundle\DependencyInjection;

use Axioma\SettingsBundle\Core\Repository;
use Axioma\SettingsBundle\Entity\EntityRepository;
use Axioma\SettingsBundle\Transformer\SettingsTransformerInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;

/**
 * This is the class that loads and manages your bundle configuration
 *
 * To learn more see {@link http://symfony.com/doc/current/cookbook/bundles/extension.html}
 */
class SettingsExtension extends Extension
{
    public const ALIAS = 'axioma_settings';

    /**
     * {@inheritDoc}
     */
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__.'/../Resources/config'));
        $loader->load('services.yml');

        $container
            ->register(
                'axioma.settings.admin.extension.orm',
                'Axioma\SettingsBundle\Admin\Extension\SettingsAdminORMExtension'
            )
            ->addTag('sonata.admin.extension', array('target' => 'axioma.settings.admin.settings'))
            ->setPublic(false);

        $container->registerForAutoconfiguration(SettingsTransformerInterface::class)
            ->addTag('axioma_settings.settings_transformer');
    }
}
