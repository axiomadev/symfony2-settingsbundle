<?php

namespace Axioma\SettingsBundle\DependencyInjection;

use Axioma\SettingsBundle\Core\Repository;
use Axioma\SettingsBundle\Entity\EntityRepository;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class SettingCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container)
    {
        $managerType = $container->getParameter('axioma.settings.manager_type');

        if ($managerType == 'odm') {
            $container->removeDefinition('axioma.settings.admin.extension.orm');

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

        $this->defineRepository($container, $managerType);
    }

    private function defineRepository($container, $managerType)
    {
        if ($managerType == 'odm') {
            $container->register('axioma.settings.repository', Repository::class)
                ->setArgument('$om', $container->findDefinition('doctrine_mongodb.odm.document_manager'))
                ->setArgument('$class', $container->getParameter('axioma.settings.class'));
        } else {
            $container->register('axioma.settings.repository', EntityRepository::class)
                ->setArgument('$entityManager', $container->findDefinition('doctrine.orm.entity_manager'))
                ->setArgument('$class', $container->getParameter('axioma.settings.class'));
        }
    }
}
