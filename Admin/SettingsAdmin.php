<?php

namespace Axioma\SettingsBundle\Admin;

use Axioma\SettingsBundle\Entity\Setting;
use Axioma\SettingsBundle\Model\SettingInterface;
use Psr\Container\ContainerInterface;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Route\RouteCollection;
use Sonata\AdminBundle\Route\RouteCollectionInterface;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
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

    private ContainerInterface $container;

    /**
     * {@inheritdoc}
     */
    public function configure(): void
    {
        parent::configure();

        $this->allowCreate = $this->container->getParameter('axioma.settings.allow_create');
        $this->allowDelete = $this->container->getParameter('axioma.settings.allow_delete');
        $this->allowEditKey = $this->container->getParameter('axioma.settings.allow_edit_key');
        $this->allowDeleteSystem = $this->container->getParameter('axioma.settings.allow_delete_system');
        $this->allowEditKeySystem = $this->container->getParameter('axioma.settings.allow_edit_key_system');
    }

    public function setContainer(ContainerInterface $container): void
    {
        $this->container = $container;
    }

    public function getIcon(): string
    {
        return 'bundles/settings/icons/settings.png';
    }

    /**
     * {@inheritDoc}
     */
    public function configureBatchActions(array $actions): array
    {
        return array();
    }

    public function canDelete(SettingInterface $object): bool
    {
        return $this->allowDelete && !$object->getIsSystem()
            || $this->allowDeleteSystem && $object->getIsSystem();
    }

    /**
     * {@inheritdoc}
     */
    public function preRemove(object $object): void
    {
        if (!$this->canDelete($object)) {
            throw new AccessDeniedException();
        }
    }

    /**
     * {@inheritDoc}
     */
    public function preUpdate(object $object): void
    {
        /** @var $object Setting */
        $this->container->get('axioma.settings')->remove($object->getKey());
    }

    /**
     * {@inheritDoc}
     */
    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter
            ->add('key');
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('key',
                null,
                array(
                    'accessor' => 'getKey',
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
                ListMapper::NAME_ACTIONS,
                null,
                array(
                    'actions' => array(
                        'edit'   => array(),
                        'delete' => array('template' => '@Settings/CRUD/list__action_delete.html.twig'),
                    ),
                )
            );
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $form): void
    {
        $subject = $this->getSubject();

        // Add Key field
        $canEditKey = !$subject->getId()
            || $this->allowEditKey && !$subject->getIsSystem()
            || $this->allowEditKeySystem && $subject->getIsSystem();
        $keyAttr = $canEditKey ? array() : array('readonly' => 'readonly');
        $form->add(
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
                    $form->add(
                        'value',
                        'ckeditor',
                        array(
                            'label' => 'admin.settings.value',
                        )
                    );
                } else {
                    $form->add(
                        'value',
                        'textarea',
                        array(
                            'label' => 'admin.settings.value',
                            'attr'  => array('class' => 'ckeditor'),
                        )
                    );
                }
                break;

            case 'int':
                $form->add(
                    'value',
                    IntegerType::class,
                    array(
                        'label' => 'admin.settings.value',
                    )
                );
                break;

            default:
                $form->add(
                    'value',
                    null,
                    array(
                        'label' => 'admin.settings.value',
                    )
                );
        }

        // Add Description field
        $form->add(
            'description',
            null,
            array(
                'label'    => 'admin.settings.description',
                'required' => false,
            )
        );

        $form->add('type', HiddenType::class);
    }

    /**
     * {@inheritdoc}
     */
    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        if (!$this->allowCreate) {
            $collection->remove('create');
        }

        if (!$this->allowDelete) {
            $collection->remove('delete');
        }
    }
}
