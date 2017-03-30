<?php

namespace Axioma\SettingsBundle\Model;

interface SettingInterface
{
    /**
     * @return int|string
     */
    public function getId();

    /**
     * @return string
     */
    public function getKey();

    /**
     * @return string
     */
    public function getValue();

    /**
     * @return string
     */
    public function getDescription();
}
