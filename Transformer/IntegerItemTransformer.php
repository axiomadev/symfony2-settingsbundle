<?php

namespace Axioma\SettingsBundle\Transformer;

use Axioma\SettingsBundle\Model;

class IntegerItemTransformer extends SettingsItemTransformer
{
    public function getSupportedTypes(): array
    {
        return [Model\IntegerItem::NAME];
    }

    public function transformValue(string $rawValue, string $type): int
    {
        return intval($rawValue);
    }

    protected function createItem(string $key, string $type, $transformedValue, int $version): Model\IntegerItem
    {
        return new Model\IntegerItem($key, $transformedValue, $version);
    }
}
