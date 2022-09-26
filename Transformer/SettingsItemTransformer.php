<?php

namespace Axioma\SettingsBundle\Transformer;

use Axioma\SettingsBundle\Core\RepositoryInterface;
use Axioma\SettingsBundle\Model;

class SettingsItemTransformer implements SettingsTransformerInterface
{
    protected RepositoryInterface $repository;

    public function __construct(RepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getSupportedTypes(): array
    {
        return ['text'];
    }

    public function transform(Model\SettingInterface $object): Model\SettingsItem
    {
        $version = $object instanceof Model\VersionableInterface ? $object->getVersion() : 1;

        return $this->createItem(
            $object->getKey(),
            $object->getType(),
            $this->transformValue($object->getValue(), $object->getType()),
            $version
        );
    }

    public function reverseTransform(
        Model\SettingsItemInterface $item,
        ?Model\SettingInterface $object = null
    ): Model\SettingInterface {
        if (null === $object) {
            $object = $this->repository->create();
            $object->setKey($item->getKey());
        }

        $object->setType($item->getType());
        $object->setValue($this->reverseTransformValue($item->getValue(), $item->getType()));

        return $object;
    }

    public function transformValue(string $rawValue, string $type)
    {
        return $rawValue;
    }

    public function reverseTransformValue($transformedValue, string $type): string
    {
        return (string) $transformedValue;
    }

    public function setValue(Model\SettingsItem $item, string $rawValue): Model\SettingsItem
    {
        return $this->createItem(
            $item->getKey(),
            $item->getType(),
            $this->transformValue($rawValue, $item->getType()),
            $item->getVersion()
        );
    }

    public function setTransformedValue(Model\SettingsItem $item, $transformedValue): Model\SettingsItem
    {
        return $this->createItem(
            $item->getKey(),
            $item->getType(),
            $transformedValue,
            $item->getVersion()
        );
    }

    protected function createItem(string $key, string $type, $transformedValue, int $version): Model\SettingsItem
    {
        return new Model\SettingsItem($key, $type, $transformedValue, $version);
    }
}
