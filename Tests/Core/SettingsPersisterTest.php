<?php

namespace Axioma\SettingsBundle\Tests\Core;

use Axioma\SettingsBundle\Core\RepositoryInterface;
use Axioma\SettingsBundle\Core\SettingsPersister;
use Axioma\SettingsBundle\Entity\Setting;
use Axioma\SettingsBundle\Exception\NotFoundException;
use Axioma\SettingsBundle\Model\SettingsItem;
use Axioma\SettingsBundle\Transformer\MetadataTransformer;
use Axioma\SettingsBundle\Transformer\SettingsItemTransformer;
use Axioma\SettingsBundle\Transformer\SettingsTransformer;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\Cache\Adapter\ArrayAdapter;

class SettingsPersisterTest extends TestCase
{
    public function testLoadCacheHit()
    {
        $key = 'test_hit';
        $item = new SettingsItem($key, 'text', 'test_value', 1);
        $cacheItem = $this->createStub(CacheItemInterface::class);
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $persister = $this->getPersister($cache);

        $cacheItem->method('isHit')
            ->willReturn(true);
        $cacheItem->method('get')
            ->willReturn($item);
        $cache->expects($this->once())
            ->method('getItem')
            ->with($this->equalTo($key))
            ->willReturn($cacheItem);
        $cache->expects($this->never())
            ->method('save');

        $this->assertSame($item, $persister->load($key));
    }

    public function testLoadCacheMiss()
    {
        $key = 'test_miss';
        $value = 'test_value';
        $object = (new Setting())
            ->setKey($key)
            ->setValue($value)
            ->setType('text')
            ->setVersion(10);
        $cacheItem = $this->createStub(CacheItemInterface::class);
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $repository = $this->createMock(RepositoryInterface::class);
        $persister = $this->getMockBuilder(SettingsPersister::class)
            ->onlyMethods(['updateCacheItem'])
            ->setConstructorArgs($this->getPersisterConstructorArgs($cache, $repository))
            ->getMock();

        $cacheItem->method('isHit')
            ->willReturn(false);
        $cache->expects($this->once())
            ->method('getItem')
            ->with($this->equalTo($key))
            ->willReturn($cacheItem);
        $repository->expects($this->once())
            ->method('findOneByKey')
            ->with($this->equalTo($key))
            ->willReturn($object);
        $repository->expects($this->once())
            ->method('refresh')
            ->with($this->equalTo($object));
        $repository->expects($this->once())
            ->method('detach')
            ->with($this->equalTo($object));
        $persister->expects($this->once())
            ->method('updateCacheItem')
            ->willReturn(true);

        $item = $persister->load($key);
        $this->assertEquals($key, $item->getKey());
        $this->assertEquals($value, $item->getValue());
        $this->assertEquals('text', $item->getType());
        $this->assertEquals(10, $item->getVersion());
    }

    public function testLoadCacheSkip()
    {
        $key = 'test_skip';
        $value = 'test_value';
        $object = (new Setting())
            ->setKey($key)
            ->setValue($value)
            ->setType('text')
            ->setVersion(10);
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $repository = $this->createMock(RepositoryInterface::class);
        $persister = $this->getMockBuilder(SettingsPersister::class)
            ->onlyMethods(['updateCacheItem'])
            ->setConstructorArgs($this->getPersisterConstructorArgs($cache, $repository))
            ->getMock();

        $cache->expects($this->never())->method('getItem');
        $repository->expects($this->once())
            ->method('findOneByKey')
            ->with($this->equalTo($key))
            ->willReturn($object);
        $repository->expects($this->once())
            ->method('refresh')
            ->with($this->equalTo($object));
        $repository->expects($this->once())
            ->method('detach')
            ->with($this->equalTo($object));
        $persister->expects($this->once())
            ->method('updateCacheItem')
            ->willReturn(true);

        $item = $persister->load($key, false);
        $this->assertEquals($key, $item->getKey());
        $this->assertEquals($value, $item->getValue());
        $this->assertEquals('text', $item->getType());
        $this->assertEquals(10, $item->getVersion());
    }

    public function testLoadRawCacheHit()
    {
        $key = 'test_hit';
        $rawKey = 'test_hit#raw';
        $cacheItem = $this->createStub(CacheItemInterface::class);
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $persister = $this->getPersister($cache);

        $cacheItem->method('isHit')
            ->willReturn(true);
        $cacheItem->method('get')
            ->willReturn('raw_value_from_cache');
        $cache->expects($this->once())
            ->method('getItem')
            ->with($this->equalTo($rawKey))
            ->willReturn($cacheItem);
        $cache->expects($this->never())
            ->method('save');

        $this->assertSame('raw_value_from_cache', $persister->loadRaw($key));
    }

    public function testLoadRawCacheMiss()
    {
        $key = 'test_miss';
        $rawKey = 'test_miss#raw';
        $cacheItem1 = $this->createStub(CacheItemInterface::class);
        $cacheItem2 = $this->createStub(CacheItemInterface::class);
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $persister = $this->getMockBuilder(SettingsPersister::class)
            ->onlyMethods(['load'])
            ->setConstructorArgs($this->getPersisterConstructorArgs($cache))
            ->getMock();

        $cacheItem1->method('isHit')
            ->willReturn(false);
        $cacheItem2->method('isHit')
            ->willReturn(true);
        $cacheItem2->method('get')
            ->willReturn('raw_value_from_cache');
        $cache->expects($this->exactly(2))
            ->method('getItem')
            ->with($this->equalTo($rawKey))
            ->willReturnOnConsecutiveCalls($cacheItem1, $cacheItem2);
        $persister->expects($this->once())
            ->method('load')
            ->with($key, false);

        $this->assertSame('raw_value_from_cache', $persister->loadRaw($key));
    }

    public function testLoadRawCacheSkip()
    {
        $key = 'test_skip';
        $rawKey = 'test_skip#raw';
        $cacheItem = $this->createStub(CacheItemInterface::class);
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $persister = $this->getMockBuilder(SettingsPersister::class)
            ->onlyMethods(['load'])
            ->setConstructorArgs($this->getPersisterConstructorArgs($cache))
            ->getMock();

        $cacheItem->method('isHit')
            ->willReturn(true);
        $cacheItem->method('get')
            ->willReturn('raw_value_from_cache');
        $cache->expects($this->once())
            ->method('getItem')
            ->with($this->equalTo($rawKey))
            ->willReturn($cacheItem);
        $persister->expects($this->once())
            ->method('load')
            ->with($key, false);

        $this->assertSame('raw_value_from_cache', $persister->loadRaw($key, false));
    }

    public function testCreateNew()
    {
        $key = 'test_create';
        $item = new SettingsItem($key, 'text', 'test_value', -1);
        $object = (new Setting())->setVersion(1);
        $repository = $this->createMock(RepositoryInterface::class);
        $persister = $this->getMockBuilder(SettingsPersister::class)
            ->onlyMethods(['removeCacheItem'])
            ->setConstructorArgs($this->getPersisterConstructorArgs(null, $repository))
            ->getMock();

        $repository->expects($this->once())
            ->method('create')
            ->willReturn($object);
        $repository->expects($this->once())
            ->method('save')
            ->with($object);
        $repository->expects($this->once())
            ->method('detach')
            ->with($this->equalTo($object));
        $persister->expects($this->once())
            ->method('removeCacheItem')
            ->with($item);

        $newItem = $persister->create($item);
        $this->assertEquals($item->getKey(), $newItem->getKey());
        $this->assertEquals($item->getType(), $newItem->getType());
        $this->assertEquals($item->getValue(), $newItem->getValue());
        $this->assertEquals(1, $newItem->getVersion());
    }

    public function testCreateExist()
    {
        $key = 'test_create';
        $item = new SettingsItem($key, 'text', 'test_value', 1);
        $persister = $this->getPersister();

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Settings item "test_create" is not new');

        $persister->create($item);
    }

    public function testSaveExist()
    {
        $key = 'test_save';
        $item = new SettingsItem($key, 'text', 'test_value', 10);
        $object = (new Setting())
            ->setKey($key)
            ->setVersion(10);
        $repository = $this->createMock(RepositoryInterface::class);
        $persister = $this->getMockBuilder(SettingsPersister::class)
            ->onlyMethods(['removeCacheItem'])
            ->setConstructorArgs($this->getPersisterConstructorArgs(null, $repository))
            ->getMock();

        $repository->expects($this->once())
            ->method('findOneByKey')
            ->with($key, 10)
            ->willReturn($object);
        $repository->expects($this->once())
            ->method('save')
            ->with($object, true, 10);
        $repository->expects($this->once())
            ->method('detach')
            ->with($this->equalTo($object));
        $persister->expects($this->once())
            ->method('removeCacheItem')
            ->with($item);

        $newItem = $persister->save($item);
        $this->assertEquals($item->getKey(), $newItem->getKey());
        $this->assertEquals($item->getType(), $newItem->getType());
        $this->assertEquals($item->getValue(), $newItem->getValue());
        $this->assertEquals(10, $newItem->getVersion());
    }

    public function testSaveNew()
    {
        $key = 'test_save';
        $item = new SettingsItem($key, 'text', 'test_value', -1);
        $persister = $this->getPersister();

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Settings item "test_save" is new');

        $persister->save($item);
    }

    public function testSaveMissing()
    {
        $key = 'test_save';
        $item = new SettingsItem($key, 'text', 'test_value', 10);
        $repository = $this->createMock(RepositoryInterface::class);
        $persister = $this->getPersister(null, $repository);

        $repository->expects($this->once())
            ->method('findOneByKey')
            ->with($key, 10)
            ->willReturn(null);

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('Parameter with key "test_save" not found');

        $persister->save($item);
    }

    public function testUpdateAndRemoveCacheItem()
    {
        $key = 'test_cache';
        $rawKey = 'test_cache#raw';
        $item = new SettingsItem($key, 'text', 'test_value', 1);
        $rawValue = 'raw_value';
        $cache = new ArrayAdapter();
        $persister = $this->getPersister($cache);

        $this->assertFalse($cache->hasItem($key));
        $this->assertFalse($cache->hasItem($rawKey));

        $persister->updateCacheItem($item, $rawValue);
        $newItem = $cache->getItem($key)->get();

        $this->assertTrue($cache->hasItem($key));
        $this->assertTrue($cache->hasItem($rawKey));
        $this->assertEquals($item, $newItem);
        $this->assertEquals($rawValue, $cache->getItem($rawKey)->get());

        $persister->removeCacheItem($newItem);

        $this->assertFalse($cache->hasItem($key));
        $this->assertFalse($cache->hasItem($rawKey));
    }

    private function getPersister($cache = null, $repository = null, $itemTransformer = null)
    {
        return new SettingsPersister(...$this->getPersisterConstructorArgs($cache, $repository, $itemTransformer));
    }

    private function getPersisterConstructorArgs($cache = null, $repository = null, $itemTransformer = null)
    {
        $repository = $repository ?? $this->createMock(RepositoryInterface::class);

        return [
            $repository,
            $itemTransformer ?? $this->getTransformer($repository),
            new MetadataTransformer(),
            $cache ?? $this->createMock(CacheItemPoolInterface::class),
            0
        ];
    }

    private function getTransformer(RepositoryInterface $repository): SettingsTransformer
    {
        return new SettingsTransformer([
            new SettingsItemTransformer($repository)
        ]);
    }
}
