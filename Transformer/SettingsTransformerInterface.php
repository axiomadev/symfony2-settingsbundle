<?php

namespace Axioma\SettingsBundle\Transformer;

use Axioma\SettingsBundle\Model;

interface SettingsTransformerInterface
{
    public function getSupportedTypes(): array;

    public function transform(Model\SettingInterface $object): Model\SettingsItem;

    public function reverseTransform(
        Model\SettingsItemInterface $item,
        ?Model\SettingInterface $object = null
    ): Model\SettingInterface;

    /**
     * @param string $rawValue
     * @param string $type
     * @return mixed
     */
    public function transformValue(string $rawValue, string $type);

    /**
     * @param mixed  $transformedValue
     * @param string $type
     * @return string
     */
    public function reverseTransformValue($transformedValue, string $type): string;

    public function setValue(Model\SettingsItem $item, string $rawValue): Model\SettingsItem;

    /**
     * @param Model\SettingsItem $item
     * @param mixed              $transformedValue
     * @return Model\SettingsItem
     */
    public function setTransformedValue(Model\SettingsItem $item, $transformedValue): Model\SettingsItem;
}
