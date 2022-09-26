<?php

namespace Axioma\SettingsBundle\Transformer;

use Axioma\SettingsBundle\Model;

class SettingsTransformer
{
    private const DEFAULT_TRANSFORMER_TYPE = 'text';

    /**
     * @var array<string, SettingsTransformerInterface>
     */
    private array $transformers;

    public function __construct(iterable $transformers)
    {
        /** @var SettingsTransformerInterface $transformer */
        foreach ($transformers as $transformer) {
            foreach ($transformer->getSupportedTypes() as $type) {
                if (!isset($this->transformers[$type])) {
                    $this->transformers[$type] = $transformer;
                }
            }
        }
    }

    public function transform(Model\SettingInterface $object): Model\SettingsItem
    {
        if (null === $transformer = $this->getTransformer($object->getType())) {
            throw new TransformationException(
                sprintf('Cannot find value transformer for "%s" of type "%s', $object->getKey(), $object->getType())
            );
        }

        return $transformer->transform($object);
    }

    public function reverseTransform(
        Model\SettingsItemInterface $item,
        ?Model\SettingInterface $object = null
    ): Model\SettingInterface {
        if (null === $transformer = $this->getTransformer($item->getType())) {
            throw new TransformationException(
                sprintf('Cannot find value transformer for "%s" of type "%s', $item->getKey(), $item->getType())
            );
        }

        return $transformer->reverseTransform($item, $object);
    }

    /**
     * @param string $rawValue
     * @param string $type
     * @return mixed
     */
    public function transformValue(string $rawValue, string $type)
    {
        if (null === $transformer = $this->getTransformer($type)) {
            throw new TransformationException(
                sprintf('Cannot find value transformer of type "%s', $type)
            );
        }

        return $transformer->transformValue($rawValue, $type);
    }

    /**
     * @param mixed  $transformedValue
     * @param string $type
     * @return string
     */
    public function reverseTransformValue($transformedValue, string $type): string
    {
        if (null === $transformer = $this->getTransformer($type)) {
            throw new TransformationException(
                sprintf('Cannot find value transformer of type "%s', $type)
            );
        }

        return $transformer->reverseTransformValue($transformedValue, $type);
    }

    public function setValue(Model\SettingsItem $item, string $rawValue): Model\SettingsItem
    {
        if (null === $transformer = $this->getTransformer($item->getType())) {
            throw new TransformationException(
                sprintf('Cannot find value transformer for "%s" of type "%s', $item->getKey(), $item->getType())
            );
        }

        return $transformer->setValue($item, $rawValue);
    }

    public function setTransformedValue(Model\SettingsItem $item, $transformedValue): Model\SettingsItem
    {
        if (null === $transformer = $this->getTransformer($item->getType())) {
            throw new TransformationException(
                sprintf('Cannot find value transformer for "%s" of type "%s', $item->getKey(), $item->getType())
            );
        }

        return $transformer->setTransformedValue($item, $transformedValue);
    }

    private function getTransformer(string $type): ?SettingsTransformerInterface
    {
        return  $this->transformers[$type] ?? $this->transformers[self::DEFAULT_TRANSFORMER_TYPE] ?? null;
    }
}
