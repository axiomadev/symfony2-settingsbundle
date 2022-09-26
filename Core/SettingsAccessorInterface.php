<?php

namespace Axioma\SettingsBundle\Core;

use Axioma\SettingsBundle\Exception;
use Axioma\SettingsBundle\Model\Metadata;
use Axioma\SettingsBundle\Model\SettingsItemInterface;

interface SettingsAccessorInterface extends SettingsReaderInterface
{
    /**
     * @param SettingsItemInterface $item
     * @param Metadata|null         $metadata
     * @return SettingsItemInterface
     * @throws Exception\DuplicateKeyException
     */
    public function createItem(SettingsItemInterface $item, ?Metadata $metadata = null): SettingsItemInterface;

    /**
     * @param SettingsItemInterface $item
     * @return SettingsItemInterface
     * @throws Exception\NotFoundException
     * @throws Exception\OutdatedVersionException
     */
    public function updateItem(SettingsItemInterface $item): SettingsItemInterface;

    /**
     * @param SettingsItemInterface $item
     * @param mixed                 $newValue The new transformed value of the given settings item
     * @return SettingsItemInterface Returns a new SettingsItem instance with the new value
     * @throws Exception\NotFoundException
     * @throws Exception\OutdatedVersionException
     */
    public function updateValue(SettingsItemInterface $item, $newValue): SettingsItemInterface;
}
