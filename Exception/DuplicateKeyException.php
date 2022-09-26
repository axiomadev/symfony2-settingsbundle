<?php

namespace Axioma\SettingsBundle\Exception;

class DuplicateKeyException extends \RuntimeException
{
    use Traits\HasKeyTrait;

    public function __construct(string $key)
    {
        $this->key = $key;

        parent::__construct(sprintf('Duplicate parameter key for "%s"', $key));
    }
}
