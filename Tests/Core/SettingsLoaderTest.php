<?php

namespace Tests\Core;

use Axioma\SettingsBundle\Core\RepositoryInterface;
use Axioma\SettingsBundle\Core\SettingsLoader;
use Axioma\SettingsBundle\Entity\Setting;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;

class SettingsLoaderTest extends TestCase
{
    public function testGetDefaultValue()
    {
        $key = 'missing_key';
        $cacheItem = $this->createStub(CacheItemInterface::class);
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $repository = $this->createMock(RepositoryInterface::class);

        $cacheItem->method('isHit')
            ->willReturn(false);
        $cache->expects($this->once())
            ->method('getItem')
            ->with($this->equalTo($key))
            ->willReturn($cacheItem);
        $cache->expects($this->never())
            ->method('save');
        $repository->expects($this->once())
            ->method('findOneByKey')
            ->with($this->equalTo($key))
            ->willReturn(null);

        $loader = new SettingsLoader($repository, $cache, 0);

        $this->assertSame('default_value', $loader->get($key, 'default_value'));
    }

    public function testGetCacheHit()
    {
        $cacheItem = $this->createStub(CacheItemInterface::class);
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $repository = $this->createStub(RepositoryInterface::class);

        $cacheItem->method('isHit')
            ->willReturn(true);
        $cacheItem->method('get')
            ->willReturn('value_from_cache');
        $cache->expects($this->once())
            ->method('getItem')
            ->with($this->equalTo('cache_hit_key'))
            ->willReturn($cacheItem);
        $cache->expects($this->never())
            ->method('save');
        $loader = new SettingsLoader($repository, $cache, 0);

        $this->assertSame('value_from_cache', $loader->get('cache_hit_key'));
    }

    public function testGetRepository()
    {
        $key = 'repository_key';
        $value = 'repository_value';
        $item = (new Setting())
            ->setKey($key)
            ->setValue($value);
        $cacheItemMiss = $this->createStub(CacheItemInterface::class);
        $cacheItemNew = $this->createMock(CacheItemInterface::class);
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $repository = $this->createMock(RepositoryInterface::class);

        $cacheItemMiss->method('isHit')
            ->willReturn(false);
        $cacheItemNew->expects($this->once())
            ->method('set')
            ->with($this->equalTo($value));
        $cache->expects($this->exactly(2))
            ->method('getItem')
            ->with($this->equalTo($key))
            ->willReturnOnConsecutiveCalls($cacheItemMiss, $cacheItemNew);
        $cache->expects($this->once())
            ->method('save')
            ->willReturn(true);
        $repository->expects($this->once())
            ->method('findOneByKey')
            ->with($this->equalTo($key))
            ->willReturn($item);

        $loader = new SettingsLoader($repository, $cache, 0);

        $this->assertSame($value, $loader->get($key));
    }

    public function testRemove()
    {
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $repository = $this->createStub(RepositoryInterface::class);

        $cache->expects($this->once())
            ->method('deleteItem')
            ->with($this->equalTo('remove_key'))
            ->willReturn(true);

        $loader = new SettingsLoader($repository, $cache, 0);

        $this->assertTrue($loader->remove('remove_key'));
    }
}
