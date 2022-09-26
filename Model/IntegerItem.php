<?php

namespace Axioma\SettingsBundle\Model;

class IntegerItem extends SettingsItem
{
    public const NAME = 'int';

    public function __construct(string $key, int $value, int $version = self::NEW_ITEM_VERSION)
    {
        parent::__construct($key, self::NAME, $value, $version);
    }

    public function getValue(): int
    {
        return $this->value;
    }
}
