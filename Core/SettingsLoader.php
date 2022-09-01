<?php

namespace Axioma\SettingsBundle\Core;

/**
 * Settings loader
 * @deprecated use SettingsReaderInterface
 */
class SettingsLoader
{
    protected SettingsReaderInterface $reader;

    public function __construct(SettingsReaderInterface $reader)
    {
        $this->reader = $reader;
    }

    /**
     * Get setting value
     *
     * @param  string $key
     * @param  mixed  $default
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $this->load($key, $default);
    }

    /**
     * Remove setting from cache storage
     *
     * @param string $key
     * @return bool
     */
    public function remove(string $key): bool
    {
        return $this->reader->invalidateCache($key);
    }

    /**
     * Load setting value
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    protected function load(string $key, $default)
    {
        return $this->reader->readRawValue($key, $default);
    }
}
