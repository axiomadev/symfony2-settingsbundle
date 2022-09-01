<?php

namespace Axioma\SettingsBundle\Core;

use Axioma\SettingsBundle\Exception;
use Axioma\SettingsBundle\Model;
use Axioma\SettingsBundle\Transformer\MetadataTransformer;
use Axioma\SettingsBundle\Transformer\SettingsTransformer;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;

/**
 * @internal
 */
class SettingsPersister
{
    protected RepositoryInterface $repository;
    protected SettingsTransformer $settingsTransformer;
    protected MetadataTransformer $metadataTransformer;
    protected CacheItemPoolInterface $cacheProvider;
    protected int $cacheLifetime;

    public function __construct(
        RepositoryInterface    $repository,
        SettingsTransformer    $settingsTransformer,
        MetadataTransformer    $metadataTransformer,
        CacheItemPoolInterface $cacheProvider,
        int                    $cacheLifetime
    ) {
        $this->repository = $repository;
        $this->settingsTransformer = $settingsTransformer;
        $this->metadataTransformer = $metadataTransformer;
        $this->cacheProvider = $cacheProvider;
        $this->cacheLifetime = $cacheLifetime;
    }

    public function load(string $key, bool $lookupCache = true): ?Model\SettingsItemInterface
    {
        if ($lookupCache) {
            try {
                $item = $this->cacheProvider->getItem($key);

                if ($item->isHit()) {
                    $item = $item->get();

                    if ($item instanceof Model\SettingsItemInterface) {
                        return $item;
                    }
                }
            } catch (InvalidArgumentException $e) {
            }
        }

        $object = $this->repository->findOneByKey($key);

        if (null !== $object) {
            $this->repository->refresh($object);

            // Save value to cache storage
            $item = $this->settingsTransformer->transform($object);
            $this->updateCacheItem($item, $object->getValue());

            $this->repository->detach($object);

            return $item;
        }

        return null;
    }

    public function loadRaw(string $key, bool $lookupCache = true)
    {
        $keyRaw = $this->getRawKey($key);

        if ($lookupCache) {
            try {
                $item = $this->cacheProvider->getItem($keyRaw);

                if ($item->isHit()) {
                    return $item->get();
                }
            } catch (InvalidArgumentException $e) {
            }
        }

        $this->load($key, false);

        $item = $this->cacheProvider->getItem($keyRaw);
        if ($item->isHit()) {
            return $item->get();
        }

        return null;
    }

    public function create(
        Model\SettingsItemInterface $item,
        ?Model\Metadata $metadata = null
    ): Model\SettingsItemInterface {
        if (!$item->isNew()) {
            throw new \InvalidArgumentException(sprintf('Settings item "%s" is not new', $item->getKey()));
        }

        $object = $this->settingsTransformer->reverseTransform($item);
        if (null !== $metadata) {
            $object = $this->metadataTransformer->reverseTransform($object, $metadata);
        }

        try {
            $this->repository->save($object);
            $this->removeCacheItem($item);

            return $this->settingsTransformer->transform($object);
        } finally {
            $this->repository->detach($object);
        }
    }

    public function save(Model\SettingsItemInterface $item): Model\SettingsItemInterface
    {
        if ($item->isNew()) {
            throw new \InvalidArgumentException(sprintf('Settings item "%s" is new', $item->getKey()));
        }
        if (null === $object = $this->repository->findOneByKey($item->getKey(), $item->getVersion())) {
            throw new Exception\NotFoundException($item->getKey());
        }

        $object = $this->settingsTransformer->reverseTransform($item, $object);

        try {
            $this->repository->save($object, true, $item->getVersion());
            $this->removeCacheItem($item);

            return $this->settingsTransformer->transform($object);
        } finally {
            $this->repository->detach($object);
        }
    }

    public function updateCacheItem(Model\SettingsItemInterface $settingsItem, $rawValue = null, ?int $lifeTime = null): bool
    {
        try {
            $keyItem = $settingsItem->getKey();
            $keyRaw = $this->getRawKey($keyItem);
            $keys = [$keyItem, $keyRaw];

            $this->cacheProvider->deleteItems($keys);

            $items = $this->cacheProvider->getItems($keys);
            if (!is_array($items)) {
                $items = iterator_to_array($items);
            }

            $items[$keyItem]->set($settingsItem);
            $items[$keyRaw]->set($rawValue);

            $lifeTime = $lifeTime ?? $this->cacheLifetime;
            if (0 !== $lifeTime) {
                $items[$keyItem]->expiresAfter($lifeTime);
                $items[$keyRaw]->expiresAfter($lifeTime);
            }

            return $this->cacheProvider->saveDeferred($items[$keyItem]) &&
                $this->cacheProvider->saveDeferred($items[$keyRaw]) &&
                $this->cacheProvider->commit();
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }

    /**
     * @param Model\SettingsItemInterface|string $settingsItem
     * @return bool
     */
    public function removeCacheItem($settingsItem): bool
    {
        $key = $settingsItem instanceof Model\SettingsItemInterface ? $settingsItem->getKey() : (string) $settingsItem;

        try {
            return $this->cacheProvider->deleteItems([
                $key,
                $this->getRawKey($key),
            ]);
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }

    private function getRawKey(string $key): string
    {
        return $key.'#raw';
    }
}
