<?php

namespace Axioma\SettingsBundle\Core;

use Symfony\Component\Cache\Adapter\ArrayAdapter;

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
     * @var ArrayAdapter
     */
    protected $cacheProvider;

    /**
     * Construct
     *
     * @param Repository $repository
     * @param ArrayAdapter $cacheProvider
     */
    public function __construct(Repository $repository, ArrayAdapter $cacheProvider)
    {
        $this->repository = $repository;
        $this->cacheProvider = $cacheProvider;
    }

    /**
     * Get setting value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get($key, $default = null)
    {
        return $this->load($key, $default);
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
        return $this->cacheProvider->get(
            $key,
            function ($item, $save) use ($key, $default) {
                // Load from database storage
                $value = $this->repository->findOneByKey($key);

                if ($value) {
                    $this->repository->getManager()->refresh($value);
                    return $value->getValue();
                }

                return $default;
            }
        );
    }

    /**
     * Save setting value
     *
     * @param string $key
     * @param mixed $value
     * @param int $lifeTime
     * @return bool
     */
    protected function save($key, $value, $lifeTime = self::DEFAULT_LIFE_TIME)
    {
        $item = $this->cacheProvider->getItem($key);
        $item->set($value);
        $item->expiresAfter(new \DateInterval('PT' . $lifeTime .'S'));
        // Set value to cache
        return $this->cacheProvider->save($item);
    }

    /**
     * Remove setting from cache storage
     *
     * @param string $key
     * @return bool
     */
    public function remove($key)
    {
        return $this->cacheProvider->deleteItem($key);
    }
}
