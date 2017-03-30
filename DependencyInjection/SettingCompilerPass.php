<?php

namespace Axioma\SettingsBundle\DependencyInjection;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class SettingCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container)
    {
        $managerType = $container->getParameter('axioma.settings.manager_type');

        if ($managerType == 'orm') {
            $container
                ->register(
                    'axioma.settings.admin.extension.orm',
                    'Axioma\SettingsBundle\Admin\Extension\SettingsAdminORMExtension'
                )
                ->addTag('sonata.admin.extension', array('target' => 'axioma.settings.admin.settings'))
                ->setPublic(false);
        } elseif ($managerType == 'odm') {
            $container
                ->register(
                    'axioma.settings.admin.extension.odm',
                    'Axioma\SettingsBundle\Admin\Extension\SettingsAdminMongoDBExtension'
                )
                ->addTag('sonata.admin.extension', array('target' => 'axioma.settings.admin.settings'))
                ->setPublic(false);

            $sonataAdminDef = $container->getDefinition('axioma.settings.admin.settings');
            list($sonataAdminTag) = $sonataAdminDef->getTag('sonata.admin');
            $sonataAdminTag['manager_type'] = 'doctrine_mongodb';
            $sonataAdminDef->clearTag('sonata.admin');
            $sonataAdminDef->addTag('sonata.admin', $sonataAdminTag);
        }
    }
}
