<?php

namespace Axioma\SettingsBundle\Model;

class SettingsItem implements SettingsItemInterface
{
    public const NEW_ITEM_VERSION = -1;
    protected const SERIALIZER_VERSION = 0;
    protected string $key;
    protected string $type;

    /**
     * @var mixed
     */
    protected $value;

    private int $version;

    /**
     * @param string $key
     * @param string $type
     * @param mixed  $value
     * @param int    $version
     */
    public function __construct(string $key, string $type, $value, int $version = self::NEW_ITEM_VERSION)
    {
        $this->key = $key;
        $this->type = $type;
        $this->value = $value;
        $this->version = $version;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getValue()
    {
        return $this->value;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function isNew(): bool
    {
        return self::NEW_ITEM_VERSION === $this->version;
    }

    public function __serialize(): array
    {
        return [self::SERIALIZER_VERSION, $this->key, $this->type, $this->value, $this->version];
    }

    public function __unserialize(array $data): void
    {
        $this->key = $data[1];
        $this->type = $data[2];
        $this->value = $data[3];
        $this->version = $data[4];
    }
}
