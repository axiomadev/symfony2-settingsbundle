<?php

namespace Axioma\SettingsBundle\Core;

use Axioma\SettingsBundle\Model\SettingInterface;

interface RepositoryInterface
{
    public function findOneByKey(string $key, ?int $lockVersion = null): ?SettingInterface;
    public function create(): SettingInterface;
    public function refresh(SettingInterface $value);
    public function save(SettingInterface $value, bool $andFlush = true, ?int $version = null);
    public function detach(SettingInterface $value);
}
