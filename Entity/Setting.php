<?php

namespace Axioma\SettingsBundle\Entity;

use Axioma\SettingsBundle\Model\SettingInterface;
use Axioma\SettingsBundle\Model\VersionableInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * @ORM\Entity
 * @ORM\Table(name="settings")
 * @UniqueEntity("key")
 */
class Setting implements SettingInterface, VersionableInterface
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @ORM\Column(name="description", type="text", nullable=true)
     */
    protected $description;

    /**
     * @ORM\Column(name="keyword", type="string", length=255, unique=true)
     * @Assert\NotBlank
     */
    protected $key;

    /**
     * @ORM\Column(name="value", type="text")
     * @Assert\NotBlank
     */
    protected $value;

    /**
     * @ORM\Column(name="type", type="string", length=20, options={"default": "text"})
     * @Assert\NotBlank
     */
    protected $type = 'text';

    /**
     * @var boolean
     * @ORM\Column(name="is_visible", type="boolean", options={"default": 1})
     */
    protected $isVisible = true;

    /**
     * System records have special options (e.g. for delete ability)
     *
     * @var boolean
     * @ORM\Column(name="is_system", type="boolean", options={"default": 0})
     */
    protected $isSystem = false;

    /**
     * @ORM\Column(type="integer")
     * @ORM\Version
     */
    protected $version;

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

    public function setVersion($version)
    {
        $this->version = $version;

        return $this;
    }

    public function getVersion()
    {
        return $this->version;
    }
}
