<?php

namespace Axioma\SettingsBundle\DependencyInjection;

use Axioma\SettingsBundle\Admin\Extension\SettingsAdminMongoDBExtension;
use Axioma\SettingsBundle\Admin\Extension\SettingsAdminORMExtension;
use Axioma\SettingsCoreBundle\DependencyInjection\SettingsCoreExtension;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class SettingCompilerPass implements CompilerPassInterface
{
    private SettingsExtension $extension;

    public function __construct(SettingsExtension $extension)
    {
        $this->extension = $extension;
    }

    public function process(ContainerBuilder $container)
    {
        $config = $this->extension->getConfig();
        $coreConfig = $container->getExtension(SettingsCoreExtension::ALIAS)->getConfig($container->getExtensionConfig(SettingsCoreExtension::ALIAS));
        $sonataAdminDef = $container->getDefinition('axioma.settings.admin.settings');
        $sonataAdminDef->setArgument(1, $coreConfig['class']);
        $sonataAdminDef->addMethodCall(
            'setPermissions',
            [
                $config['allow_create'],
                $config['allow_delete'],
                $config['allow_edit_key'],
                $config['allow_delete_system'],
                $config['allow_edit_key_system'],
            ]
        );
        if ($container->has('fos_ck_editor.form.type')) {
            $sonataAdminDef->addMethodCall('useFosCkEditor');
        }
        list($sonataAdminTag) = $sonataAdminDef->getTag('sonata.admin');
        $sonataAdminTag['group'] = $config['group'];
        $sonataAdminTag['label'] = $config['label'];
        $sonataAdminDef->clearTag('sonata.admin');
        $sonataAdminDef->addTag('sonata.admin', $sonataAdminTag);

        if ('orm' === $coreConfig['manager_type']) {
            $container
                ->register(
                    'axioma.settings.admin.extension.orm',
                    SettingsAdminORMExtension::class
                )
                ->addTag('sonata.admin.extension', array('target' => 'axioma.settings.admin.settings'))
                ->setPublic(false);
        } elseif ('odm' === $coreConfig['manager_type']) {
            $container
                ->register(
                    'axioma.settings.admin.extension.odm',
                    SettingsAdminMongoDBExtension::class
                )
                ->addTag('sonata.admin.extension', array('target' => 'axioma.settings.admin.settings'))
                ->setPublic(false);

            $sonataAdminTag['manager_type'] = 'doctrine_mongodb';
        }
    }
}
