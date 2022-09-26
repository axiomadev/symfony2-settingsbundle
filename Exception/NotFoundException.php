<?php

namespace Axioma\SettingsBundle\Exception;

class NotFoundException extends \RuntimeException
{
    use Traits\HasKeyTrait;

    public function __construct(string $key)
    {
        $this->key = $key;

        parent::__construct(sprintf('Parameter with key "%s" not found', $key));
    }
}
