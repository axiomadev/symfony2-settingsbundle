<?php

namespace Axioma\SettingsBundle\Core;

use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;

/**
 * Settings loader
 */
class SettingsLoader
{
    protected RepositoryInterface $repository;
    protected CacheItemPoolInterface $cacheProvider;
    protected int $cacheLifetime;

    public function __construct(
        RepositoryInterface $repository,
        CacheItemPoolInterface $cacheProvider,
        int $cacheLifetime
    ) {
        $this->repository = $repository;
        $this->cacheProvider = $cacheProvider;
        $this->cacheLifetime = $cacheLifetime;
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
        try {
            return $this->cacheProvider->deleteItem($key);
        } catch (InvalidArgumentException $e) {
            return false;
        }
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
        try {
            $item = $this->cacheProvider->getItem($key);

            if ($item->isHit()) {
                return $item->get();
            }
        } catch (InvalidArgumentException $e) {
        }

        $value = $this->repository->findOneByKey($key);

        if ($value) {
            $this->repository->refresh($value);

            // Save value to cache storage
            $this->save($key, $value->getValue());

            return $value->getValue();
        }

        return $default;
    }

    /**
     * Save setting value
     *
     * @param string   $key
     * @param mixed    $value
     * @param int|null $lifeTime
     * @return bool
     */
    protected function save(string $key, $value, ?int $lifeTime = null): bool
    {
        try {
            $this->cacheProvider->deleteItem($key);

            $item = $this->cacheProvider->getItem($key);
            $item->set($value);

            $lifeTime = $lifeTime ?? $this->cacheLifetime;
            if (0 !== $lifeTime) {
                $item->expiresAfter($lifeTime);
            }

            return $this->cacheProvider->save($item);
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }
}
