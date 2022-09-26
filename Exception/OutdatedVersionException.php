<?php

namespace Axioma\SettingsBundle\Exception;

class OutdatedVersionException extends \RuntimeException
{
    use Traits\HasKeyTrait;

    private int $outdatedVersion;

    public function __construct(string $key, int $outdatedVersion)
    {
        $this->key = $key;
        $this->outdatedVersion = $outdatedVersion;

        parent::__construct(
            sprintf('The version %d of parameter "%s" is outdated', $this->outdatedVersion, $this->key)
        );
    }

    public function getOutdatedVersion(): int
    {
        return $this->outdatedVersion;
    }
}
