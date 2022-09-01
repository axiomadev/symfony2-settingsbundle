<?php

namespace Axioma\SettingsBundle\Core;

use Axioma\SettingsBundle\Model\SettingsItemInterface;

interface SettingsReaderInterface
{
    public function readItem(string $key, bool $lookupCache = true): ?SettingsItemInterface;

    /**
     * Gets transformed value of the settings item.
     *
     * @param string     $key
     * @param mixed|null $default
     * @return mixed|null
     */
    public function readValue(string $key, $default = null);

    /**
     * Gets not transformed value of the settings item.
     *
     * @param string      $key
     * @param string|null $default
     * @return string|null
     */
    public function readRawValue(string $key, ?string $default = null): ?string;

    public function invalidateCache(string $key): bool;
}
