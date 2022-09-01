<?php

namespace Axioma\SettingsBundle\Core;

use Axioma\SettingsBundle\Model\Metadata;
use Axioma\SettingsBundle\Model\SettingsItemInterface;
use Axioma\SettingsBundle\Transformer\SettingsTransformer;

final class SettingsAccessor extends SettingsReader implements SettingsAccessorInterface
{
    private SettingsTransformer $transformer;

    public function __construct(SettingsPersister $persister, SettingsTransformer $transformer)
    {
        parent::__construct($persister);

        $this->transformer = $transformer;
    }

    public function createItem(SettingsItemInterface $item, ?Metadata $metadata = null): SettingsItemInterface
    {
        return $this->persister->create($item, $metadata);
    }

    public function updateItem(SettingsItemInterface $item): SettingsItemInterface
    {
        return $this->persister->save($item);
    }

    public function updateValue(SettingsItemInterface $item, $newValue): SettingsItemInterface
    {
        return $this->updateItem($this->transformer->setTransformedValue($item, $newValue));
    }
}
