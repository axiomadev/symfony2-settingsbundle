<?php

namespace Axioma\SettingsBundle\Core;

use Axioma\SettingsBundle\Model\SettingInterface;
use Doctrine\Common\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * @deprecated EntityRepository and DocumentRepository should be used instead
 */
final class Repository implements RepositoryInterface
{
    /**
     * @var ObjectManager
     */
    protected $om;

    /**
     * @var string
     */
    protected $class;

    /**
     * Construct
     *
     * @param ContainerInterface $container
     * @param string $managerType
     * @param string $class
     */
    public function __construct($om, $class)
    {
        $this->om = $om;
        $this->class = $class;
    }

    /**
     * @return ObjectManager
     */
    public function getManager()
    {
        return $this->om;
    }

    /**
     * @return \Doctrine\Common\Persistence\ObjectRepository
     */
    public function getRepository()
    {
        return $this->om->getRepository($this->class);
    }

    public function findOneByKey(string $key, ?int $lockVersion = null): ?SettingInterface
    {
        return $this->getRepository()->findOneBy(array('key' => $key));
    }

    public function create(): SettingInterface {
        return new $this->class();
    }

    public function refresh(SettingInterface $value)
    {
        $this->getManager()->refresh($value);
    }

    public function save(SettingInterface $value, bool $andFlush = true, ?int $version = null)
    {
        throw new \RuntimeException('Not implemented');
    }

    public function detach(SettingInterface $value)
    {
        throw new \RuntimeException('Not implemented');
    }
}
