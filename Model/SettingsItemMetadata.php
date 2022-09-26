<?php

namespace Axioma\SettingsBundle\Model;

class SettingsItemMetadata extends Metadata
{
    private string $key;
    private int $version = 1;

    public function __construct(string $key, array $data)
    {
        if (array_key_exists('version', $data)) {
            $this->version = $data['version'];
            unset($data['version']);
        }
        $this->applyProps($data);
        $this->key = $key;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getVersion(): int
    {
        return $this->version;
    }
}
