<?php

namespace Axioma\SettingsBundle;

use Axioma\SettingsBundle\DependencyInjection\SettingCompilerPass;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class SettingsBundle extends Bundle
{
    public function build(ContainerBuilder $container)
    {
        parent::build($container);

        $container->addCompilerPass(new SettingCompilerPass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 100);
    }
}
