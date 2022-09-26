<?php

namespace Axioma\SettingsBundle\Core;

use Axioma\SettingsBundle\Model\SettingsItemInterface;

class SettingsReader implements SettingsReaderInterface
{
    protected SettingsPersister $persister;

    public function __construct(SettingsPersister $persister)
    {
        $this->persister = $persister;
    }

    public function readItem(string $key, bool $lookupCache = true): ?SettingsItemInterface
    {
        return $this->persister->load($key, $lookupCache);
    }

    public function readValue(string $key, $default = null)
    {
        $item = $this->readItem($key);

        return null === $item ? $default : $item->getValue();
    }

    public function readRawValue(string $key, ?string $default = null): ?string
    {
        return $this->persister->loadRaw($key) ?? $default;
    }

    public function invalidateCache(string $key): bool
    {
        return $this->persister->removeCacheItem($key);
    }
}
