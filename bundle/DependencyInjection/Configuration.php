<?php

namespace Axioma\SettingsBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * This is the class that validates and merges configuration from your app/config files
 *
 * To learn more see {@link http://symfony.com/doc/current/cookbook/bundles/extension.html#cookbook-bundles-extension-config-class}
 */
class Configuration implements ConfigurationInterface
{
    /**
     * {@inheritDoc}
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder(SettingsExtension::ALIAS);
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->scalarNode('group')
                    ->defaultValue('admin.settings.group')
                    ->cannotBeEmpty()
                ->end()
                ->scalarNode('label')
                    ->defaultValue('admin.settings.label')
                    ->cannotBeEmpty()
                ->end()
                ->booleanNode('allow_create')
                    ->defaultValue(true)
                ->end()
                ->booleanNode('allow_delete')
                    ->defaultValue(true)
                ->end()
                ->booleanNode('allow_edit_key')
                    ->defaultValue(true)
                ->end()
                ->booleanNode('allow_delete_system')
                    ->defaultValue(false)
                ->end()
                ->booleanNode('allow_edit_key_system')
                    ->defaultValue(false)
                ->end()
            ->end();

        return $treeBuilder;
    }
}
