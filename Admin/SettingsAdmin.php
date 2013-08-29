<?php

namespace Axioma\SettingsBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;

/**
 * Setting administer
 */
class SettingsAdmin extends Admin
{
    protected $baseRouteName = 'settings';
    protected $baseRoutePattern = 'settings';
    protected $classnameLabel = 'settings';

    public function getIcon()
    {
        return 'bundles/settings/icons/settings.png';
    }

    /**
     * {@inheritDoc}
     */
    public function getBatchActions()
    {
        return array();
    }

    /**
     * {@inheritDoc}
     */
    protected function configureDatagridFilters(DatagridMapper $mapper)
    {
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add(
                'key',
                null,
                array(
                    'label' => 'Key',
                    'sortable' => false
                )
            )
            ->add(
                'value',
                null,
                array(
                    'label' => 'Value',
                    'sortable' => false
                )
            )
            ->add(
                'description',
                null,
                array(
                    'label' => 'Description',
                    'sortable' => false
                )
            )
            ->add(
                '_action',
                '_action',
                array(
                    'label' => 'Actions',
                    'actions' => array(
                        'edit' => array(),
                        'delete' => array()
                    )
                )
            );
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper
            ->add(
                'key',
                null,
                array(
                    'label' => 'Key'
                )
            )
            ->add(
                'value',
                null,
                array(
                    'label' => 'Value',
                )
            )
            ->add(
                'description',
                null,
                array(
                    'label' => 'Description',
                    'required' => false
                )
            );
    }

    /**
     * {@inheritDoc}
     */
    public function preUpdate($object)
    {
        /** @var $object \Axioma\Entity\Setting */
        $this->getConfigurationPool()
            ->getContainer()
            ->get('settings')
            ->remove($object->getKey());
    }
}