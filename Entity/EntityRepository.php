<?php

namespace Axioma\SettingsBundle\Entity;

use Axioma\SettingsBundle\Core\RepositoryInterface;
use Axioma\SettingsBundle\Exception\DuplicateKeyException;
use Axioma\SettingsBundle\Exception\OutdatedVersionException;
use Axioma\SettingsBundle\Model\SettingInterface;
use Axioma\SettingsBundle\Model\VersionableInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\OptimisticLockException;

final class EntityRepository implements RepositoryInterface
{
    private EntityManagerInterface $entityManager;

    /**
     * @var \Doctrine\Persistence\ObjectRepository
     */
    private $repository;

    /**
     * @var string
     */
    private $class;

    /**
     * @param EntityManagerInterface $entityManager
     * @param string                 $class
     */
    public function __construct(EntityManagerInterface $entityManager, $class)
    {
        $this->entityManager = $entityManager;
        $this->class = $class;
    }

    public function findOneByKey(string $key, ?int $lockVersion = null): ?SettingInterface
    {
        $object = $this->getRepository()->findOneBy(['key' => $key]);

        if (null !== $lockVersion) {
            try {
                $this->entityManager->lock($object, LockMode::OPTIMISTIC, $lockVersion);
            } catch (OptimisticLockException $e) {
                throw new OutdatedVersionException($key, $lockVersion);
            }
        }

        return $object;
    }

    public function create(): SettingInterface
    {
        return new $this->class();
    }

    public function refresh(SettingInterface $value)
    {
        $this->entityManager->refresh($value);
    }

    public function save(SettingInterface $value, bool $andFlush = true, ?int $version = null)
    {
        if (null !== $version &&
            $this->entityManager->contains($value) &&
            $value instanceof VersionableInterface
        ) {
            try {
                $this->entityManager->lock($value, LockMode::OPTIMISTIC, $version);
            } catch (OptimisticLockException $e) {
                throw new OutdatedVersionException($value->getKey(), $version);
            }
        }

        $this->entityManager->persist($value);

        if ($andFlush) {
            try {
                $this->entityManager->flush();
            } catch (OptimisticLockException $e) {
                throw new OutdatedVersionException($value->getKey(), $version);
            } catch (UniqueConstraintViolationException $e) {
                throw new DuplicateKeyException($value->getKey());
            }
        }
    }

    public function detach(SettingInterface $value)
    {
        $this->entityManager->detach($value);
    }

    /**
     * @return \Doctrine\Persistence\ObjectRepository
     */
    private function getRepository()
    {
        if (isset($this->repository)) {
            return $this->repository;
        }

        return $this->repository = $this->entityManager->getRepository($this->class);
    }
}
