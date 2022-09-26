<?php

namespace Axioma\SettingsBundle\Exception\Traits;

trait HasKeyTrait
{
    private string $key;

    public function getKey(): string
    {
        return $this->key;
    }
}
