<?php

namespace Axioma\SettingsBundle\Model;

interface VersionableInterface
{
    /**
     * @return int
     */
    public function getVersion();

    /**
     * @param int $version
     * @return $this
     */
    public function setVersion($version);
}
