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

    /**
     * @return string
     */
    public function getType();

    /**
     * @return boolean
     */
    public function getIsVisible();

    /**
     * @return boolean
     */
    public function getIsSystem();

    /**
     * @param string $key
     */
    public function setKey($key);

    /**
     * @param string $value
     */
    public function setValue($value);

    /**
     * @param string $description
     */
    public function setDescription($description);

    /**
     * @param string $type
     */
    public function setType($type);

    /**
     * @param boolean $isVisible
     */
    public function setIsVisible($isVisible);

    /**
     * @param boolean $isSystem
     */
    public function setIsSystem($isSystem);
}
