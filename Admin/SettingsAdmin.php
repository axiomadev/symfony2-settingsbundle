<?php

namespace Axioma\SettingsBundle\Admin;

use Axioma\SettingsBundle\Entity\Setting;
use Axioma\SettingsBundle\Model\SettingInterface;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Route\RouteCollection;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * Setting administer
 */
class SettingsAdmin extends AbstractAdmin
{
    protected $baseRouteName = 'settings';
    protected $baseRoutePattern = 'settings';
    protected $classnameLabel = 'settings';

    protected $allowCreate = true;
    protected $allowDelete = true;
    protected $allowEditKey = true;
    protected $allowDeleteSystem = false;
    protected $allowEditKeySystem = true;

    /**
     * {@inheritdoc}
     */
    public function configure()
    {
        parent::configure();

        $container = $this->getConfigurationPool()->getContainer();
        $this->allowCreate = $container->getParameter('axioma.settings.allow_create');
        $this->allowDelete = $container->getParameter('axioma.settings.allow_delete');
        $this->allowEditKey = $container->getParameter('axioma.settings.allow_edit_key');
        $this->allowDeleteSystem = $container->getParameter('axioma.settings.allow_delete_system');
        $this->allowEditKeySystem = $container->getParameter('axioma.settings.allow_edit_key_system');
    }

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

    public function canDelete(SettingInterface $object)
    {
        return $this->allowDelete && !$object->getIsSystem()
            || $this->allowDeleteSystem && $object->getIsSystem();
    }

    /**
     * {@inheritdoc}
     */
    public function preRemove($object)
    {
        if (!$this->canDelete($object)) {
            throw new AccessDeniedException();
        }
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
                    'label'    => 'admin.settings.key',
                    'sortable' => false,
                )
            )
            ->add(
                'value',
                null,
                array(
                    'label'    => 'admin.settings.value',
                    'sortable' => false,
                )
            )
            ->add(
                'description',
                null,
                array(
                    'label'    => 'admin.settings.description',
                    'sortable' => false,
                )
            )
            ->add(
                '_action',
                '_action',
                array(
                    'actions' => array(
                        'edit'   => array(),
                        'delete' => array('template' => 'SettingsBundle:CRUD:list__action_delete.html.twig'),
                    ),
                )
            );
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $subject = $this->getSubject();

        // Add Key field
        $canEditKey = !$subject->getId()
            || $this->allowEditKey && !$subject->getIsSystem()
            || $this->allowEditKeySystem && $subject->getIsSystem();
        $keyAttr = $canEditKey ? array() : array('readonly' => 'readonly');
        $formMapper->add(
            'key',
            TextType::class,
            array(
                'label' => 'admin.settings.key',
                'attr'  => $keyAttr,
            )
        );

        // Add Value field
        $type = $subject->getType();
        switch ($type) {
            case 'wysiwyg':
                // support IvoryCKEditorBundle
                if ($this->getConfigurationPool()->getContainer()->has('ivory_ck_editor.form.type')) {
                    $formMapper->add(
                        'value',
                        'ckeditor',
                        array(
                            'label' => 'admin.settings.value',
                        )
                    );
                } else {
                    $formMapper->add(
                        'value',
                        'textarea',
                        array(
                            'label' => 'admin.settings.value',
                            'attr'  => array('class' => 'ckeditor'),
                        )
                    );
                }
                break;

            default:
                $formMapper->add(
                    'value',
                    null,
                    array(
                        'label' => 'admin.settings.value',
                    )
                );
        }

        // Add Description field
        $formMapper->add(
            'description',
            null,
            array(
                'label'    => 'admin.settings.description',
                'required' => false,
            )
        );

        $formMapper->add('type', HiddenType::class);
    }

    /**
     * {@inheritDoc}
     */
    public function preUpdate($object)
    {
        /** @var $object Setting */
        $this->getConfigurationPool()
            ->getContainer()
            ->get('axioma.settings')
            ->remove($object->getKey());
    }

    /**
     * {@inheritdoc}
     */
    protected function configureRoutes(RouteCollection $collection)
    {
        if (!$this->allowCreate) {
            $collection->remove('create');
        }

        if (!$this->allowDelete) {
            $collection->remove('delete');
        }
    }
}
