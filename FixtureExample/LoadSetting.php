<?php

namespace Axioma\SettingsBundle\FixtureExample;

use Axioma\SettingsBundle\Entity\Setting;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Common\Persistence\ObjectManager;

/**
 * Note! Files should be in 'web/uploads/settings' folder
 *
 * Class LoadSetting
 * @package Axioma\SettingsBundle\FixtureExample
 */
class LoadSetting extends AbstractFixture
{
    /**
     * {@inheritDoc}
     */
    public function load(ObjectManager $manager)
    {
        foreach ($this->getSettings() as $option) {
            $setting = new Setting();
            $setting->setKey($option['key']);

            switch ($option['type']) {
                case 'text':
                    $setting->setValue($option['value']);

                    break;
                case 'select':
                    $setting->setValue(
                        json_encode(
                            array(
                                'options' => $option['options'],
                                'chosen_option' => array($option['chosen_option'] => $option['options']['chosen_option'])
                            )
                        )
                    );

                    break;
                case 'file':
                    $setting->setPath($option['filename']);

                    break;
                default: break;
            }

            $manager->persist($setting);
        }

        $manager->flush();
    }

    public function getSettings()
    {
        return array(
            array(
                'key' => 'keyword-text-type',
                'type' => 'text',
                'value' => '24'
            ),
            array(
                'key' => 'keyword-select-type',
                'type' => 'select',
                'options' => array(
                    'value1' => 'text1',
                    'value2' => 'text2',
                    'value3' => 'text3',
                    'value4' => 'text4'
                ),
                'chosen_option' => 'value2'
            ),
            array(
                'key' => 'keyword-file-type',
                'type' => 'file',
                'filename' => 'image.jpg'
            )
        );
    }
}