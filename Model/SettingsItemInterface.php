<?php

namespace Axioma\SettingsBundle\Model;

interface SettingsItemInterface
{
    public function isNew(): bool;
    public function getKey(): string;
    public function getType(): string;
    public function getVersion(): int;

    /**
     * @return mixed
     */
    public function getValue();
}
