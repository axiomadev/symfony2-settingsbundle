<?php

namespace Axioma\SettingsBundle\Core;

use Axioma\SettingsBundle\Model\SettingInterface;

interface RepositoryInterface
{
    public function findOneByKey(string $key): ?SettingInterface;
    public function create(): SettingInterface;
    public function refresh(SettingInterface $value);
}
