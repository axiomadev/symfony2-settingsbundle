<?php

namespace Axioma\SettingsBundle;

use Axioma\SettingsBundle\DependencyInjection\SettingCompilerPass;
use Axioma\SettingsBundle\DependencyInjection\SettingsExtension;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class SettingsBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);
        $extension = $this->getContainerExtension();

        if ($extension instanceof SettingsExtension) {
            $container->addCompilerPass(new SettingCompilerPass($extension), PassConfig::TYPE_BEFORE_OPTIMIZATION, 100);
        }
    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        if (!$this->extension) {
            $this->extension = new SettingsExtension();
        }

        return $this->extension;
    }

    /**
     * Configure the Symfony 5 directory structure
     * TODO: #symfony61 Remove this method and extend from AbstractBundle
     *
     * @return string
     */
    public function getPath(): string
    {
        if (null === $this->path) {
            $reflected = new \ReflectionObject($this);
            $this->path = \dirname($reflected->getFileName(), 2);
        }

        return $this->path;
    }
}
