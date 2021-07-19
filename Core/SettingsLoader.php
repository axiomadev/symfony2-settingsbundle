<?php

namespace Axioma\SettingsBundle\Core;

use Symfony\Component\Cache\Adapter\FilesystemAdapter;

/**
 * Settings loader
 *
 * In cache provider must use namespace (Example: "settings_")
 * Each cache provider in Doctrine system have a namespace option
 *
 * @todo: Use static cache?
 */
class SettingsLoader
{
    const DEFAULT_LIFE_TIME = 3600;

    /**
     * @var Repository
     */
    protected $repository;

    /**
     * @var Cache
     */
    protected $cacheProvider;

    /**
     * Construct
     *
     * @param Repository        $repository
     */
    public function __construct(Repository $repository)
    {
        $this->repository = $repository;
        $this->cacheProvider = new FilesystemAdapter();
    }

    /**
     * Get setting value
     *
     * @param  string $key
     * @param  mixed  $default
     * @return mixed
     */
    public function get($key, $default = null)
    {
        return $this->load($key, $default)->get();
    }

    /**
     * Remove setting from cache storage
     *
     * @param string $key
     * @return bool
     */
    public function remove($key)
    {
        if ($this->cacheProvider->hasItem($key)) {
            return $this->cacheProvider->delete($key);
        }

        return true;
    }

    /**
     * Load setting value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    protected function load($key, $default)
    {
        if ($this->cacheProvider->hasItem($key)) {
            return $this->cacheProvider->getItem($key);
        }

        $value = $this->repository->findOneByKey($key);

        if ($value) {
            $this->repository->getManager()->refresh($value);

            // Save value to cache storage
            $this->save($key, $value->getValue());
            return $value->getValue();
        }

        return $default;
    }

    /**
     * Save setting value
     *
     * @param string $key
     * @param mixed  $value
     * @param int    $lifeTime
     * @return bool
     */
    protected function save($key, $value, $lifeTime = self::DEFAULT_LIFE_TIME)
    {
        if ($this->cacheProvider->hasItem($key)) {
            // Remove old value
            $this->cacheProvider->delete($key);
        }

        $item = $this->cacheProvider->getItem($key);
        $item->set($value);
        $item->expiresAfter($lifeTime);
        return $this->cacheProvider->save($item);
    }
}
