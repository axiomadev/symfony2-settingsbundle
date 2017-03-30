<?php

namespace Axioma\SettingsBundle\Document;

use Axioma\SettingsBundle\Model\SettingInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\Bundle\MongoDBBundle\Validator\Constraints\Unique as MongoDBUnique;
use Doctrine\ODM\MongoDB\Mapping\Annotations as MongoDB;

/**
 * @MongoDB\Document(collection="settings")
 * @MongoDBUnique(fields={"key"})
 */
class Setting implements SettingInterface
{
    /**
     * @MongoDB\Id
     */
    private $id;

    /**
     * @MongoDB\String
     */
    protected $description;

    /**
     * @MongoDB\String(name="keyword")
     * @Assert\NotBlank
     */
    protected $key;

    /**
     * @MongoDB\String
     * @Assert\NotBlank
     */
    protected $value;

    /**
     * @MongoDB\String
     * @Assert\NotBlank
     */
    protected $type = 'text';

    /**
     * @MongoDB\Boolean
     */
    protected $isVisible = true;

    /**
     * System records have special options (e.g. for delete ability)
     *
     * @MongoDB\Boolean
     */
    protected $isSystem = false;

    /**
     * Get ID
     *
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set description
     *
     * @param string $description
     * @return Setting
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set key
     *
     * @param string $key
     * @return Setting
     */
    public function setKey($key)
    {
        $this->key = $key;

        return $this;
    }

    /**
     * Get key
     *
     * @return string
     */
    public function getKey()
    {
        return $this->key;
    }

    /**
     * Set value
     *
     * @param string $value
     * @return Setting
     */
    public function setValue($value)
    {
        $this->value = $value;

        return $this;
    }

    /**
     * Get value
     *
     * @return mixed
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * Set type
     *
     * @param string $type
     * @return Setting
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return mixed
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * __toString
     */
    public function __toString()
    {
        return $this->key ?: '';
    }

    /**
     * Set isVisible
     *
     * @param boolean $isVisible
     * @return Setting
     */
    public function setIsVisible($isVisible)
    {
        $this->isVisible = $isVisible;

        return $this;
    }

    /**
     * Get isVisible
     *
     * @return boolean
     */
    public function getIsVisible()
    {
        return $this->isVisible;
    }

    /**
     * Set isSystem
     *
     * @param boolean $isSystem
     * @return Setting
     */
    public function setIsSystem($isSystem)
    {
        $this->isSystem = $isSystem;

        return $this;
    }

    /**
     * Get isSystem
     *
     * @return boolean
     */
    public function getIsSystem()
    {
        return $this->isSystem;
    }
}
