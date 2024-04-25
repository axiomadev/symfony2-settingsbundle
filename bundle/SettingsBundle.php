<?php

namespace Axioma\SettingsBundle;

use Axioma\SettingsBundle\DependencyInjection\SettingCompilerPass;
use Axioma\SettingsBundle\DependencyInjection\SettingsExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class SettingsBundle extends Bundle
{
    public function build(ContainerBuilder $container)
    {
        parent::build($container);
        $extension = $this->getContainerExtension();

        if ($extension instanceof SettingsExtension) {
            $container->addCompilerPass(new SettingCompilerPass($extension));
        }
    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        if (!$this->extension) {
            $this->extension = new SettingsExtension();
        }

        return $this->extension;
    }
}
