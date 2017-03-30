<?php

namespace Axioma\SettingsBundle\Core;

use Doctrine\Common\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ContainerInterface;

final class Repository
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
    public function __construct(ContainerInterface $container, $managerType, $class)
    {
        $managerService = ($managerType == 'odm') ? 'doctrine_mongodb' : 'doctrine';

        $this->om = $container->get($managerService)->getManager();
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

    /**
     * @param string $key
     *
     * @return \Axioma\SettingsBundle\Model\SettingInterface
     */
    public function findOneByKey($key)
    {
        return $this->getRepository()->findOneBy(array('key' => $key));
    }

    /**
     * @return \Axioma\SettingsBundle\Model\SettingInterface
     */
    public function create() {
        return new $this->class();
    }
}
