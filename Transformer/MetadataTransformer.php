<?php

namespace Axioma\SettingsBundle\Transformer;

use Axioma\SettingsBundle\Model;

class MetadataTransformer
{
    public function transform(Model\SettingInterface $object): Model\SettingsItemMetadata
    {
        return new Model\SettingsItemMetadata(
            $object->getKey(),
            [
                'version' => $object instanceof Model\VersionableInterface ? $object->getVersion() : 1,
                'isSystem' => $object->getIsSystem(),
                'isVisible' => $object->getIsVisible(),
                'description' => $object->getDescription(),
            ]
        );
    }

    public function reverseTransform(
        Model\SettingInterface $object,
        Model\Metadata $meta
    ): Model\SettingInterface {
        $object->setIsSystem($meta->isSystem());
        $object->setIsVisible($meta->isVisible());
        $object->setDescription($meta->getDescription());

        return $object;
    }
}
