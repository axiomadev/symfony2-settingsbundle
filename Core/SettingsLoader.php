<?php

namespace Axioma\SettingsBundle\Core;

use Doctrine\Common\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Doctrine\Common\Cache\Cache;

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
     * @var ObjectManager
     */
    protected $om;

    /**
     * @var Cache
     */
    protected $cacheProvider;

    /**
     * @var string
     */
    protected $class;

    /**
     * @var ContainerInterface
     */
    protected $container;

    /**
     * Construct
     *
     * @param ContainerInterface $container
     * @param string $managerType
     * @param Cache $cacheProvider
     * @param string $class
     */
    public function __construct(ContainerInterface $container, $managerType, Cache $cacheProvider, $class)
    {
        $this->container = $container;
        $managerService = ($managerType == 'odm') ? 'doctrine_mongodb' : 'doctrine';

        $this->om = $this->container->get($managerService)->getManager();
        $this->cacheProvider = $cacheProvider;
        $this->class = $class;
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
        if ($this->cacheProvider->contains($key)) {
            // Load from cache storage
            return $this->cacheProvider->fetch($key);
        } else {
            // Load from database storage

            $value = $this->om->getRepository($this->class)
                ->findOneBy(array('key' => $key));

            if ($value) {
                // Save value to cache storage
                $this->save($key, $value->getValue());
                return $value->getValue();
            }
        }

        return $default;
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
        if ($this->cacheProvider->contains($key)) {
            // Remove old value
            $this->cacheProvider->delete($key);
        }

        // Set value to cache
        return $this->cacheProvider->save($key, $value, $lifeTime);
    }

    /**
     * Remove setting from cache storage
     *
     * @param string $key
     * @return bool
     */
    public function remove($key)
    {
        if ($this->cacheProvider->contains($key)) {
            return $this->cacheProvider->delete($key);
        }

        return true;
    }
}