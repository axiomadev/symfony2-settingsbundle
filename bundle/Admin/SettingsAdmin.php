<?php

namespace Axioma\SettingsBundle\Admin;

use Axioma\SettingsCore\Core\SettingsReaderInterface;
use Axioma\SettingsCore\Model\SettingInterface;
use Axioma\SettingsCoreBundle\Entity\Setting;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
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
    protected $classnameLabel = 'settings';

    protected $allowCreate = true;
    protected $allowDelete = true;
    protected $allowEditKey = true;
    protected $allowDeleteSystem = false;
    protected $allowEditKeySystem = true;
    protected $useFosCkEditor = false;

    private SettingsReaderInterface $settingsReader;

    public function __construct(SettingsReaderInterface $settingsReader)
    {
        $this->settingsReader = $settingsReader;
        parent::__construct();
    }

    public function setPermissions($allowCreate, $allowDelete, $allowEditKey, $allowDeleteSystem, $allowEditKeySystem): void
    {
        $this->allowCreate = $allowCreate;
        $this->allowDelete = $allowDelete;
        $this->allowEditKey = $allowEditKey;
        $this->allowDeleteSystem = $allowDeleteSystem;
        $this->allowEditKeySystem = $allowEditKeySystem;
    }

    public function setSettingsReader(SettingsReaderInterface $settingsReader): void
    {
        $this->settingsReader = $settingsReader;
    }

    public function useFosCkEditor(): void
    {
        $this->useFosCkEditor = true;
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
        return [];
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
        /** @var $object Setting */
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
        $this->settingsReader->invalidateCache($object->getKey());
    }

    protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
    {
        return 'settings';
    }

    protected function generateBaseRouteName(bool $isChildAdmin = false): string
    {
        return 'settings';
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
            ->add(
                'key',
                null,
                [
                    'accessor' => 'getKey',
                    'label'    => 'admin.settings.key',
                    'sortable' => false,
                ]
            )
            ->add(
                'value',
                null,
                [
                    'label'    => 'admin.settings.value',
                    'sortable' => false,
                ]
            )
            ->add(
                'description',
                null,
                [
                    'label'    => 'admin.settings.description',
                    'sortable' => false,
                ]
            )
            ->add(
                ListMapper::NAME_ACTIONS,
                null,
                [
                    'actions' => [
                        'edit'   => [],
                        'delete' => ['template' => '@Settings/CRUD/list__action_delete.html.twig'],
                    ],
                ]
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
        $keyAttr = $canEditKey ? [] : ['readonly' => 'readonly'];
        $form->add(
            'key',
            TextType::class,
            [
                'label' => 'admin.settings.key',
                'attr'  => $keyAttr,
            ]
        );

        // Add Value field
        $type = $subject->getType();
        switch ($type) {
            case 'wysiwyg':
                // support IvoryCKEditorBundle
                if ($this->useFosCkEditor) {
                    $form->add(
                        'value',
                        'ckeditor',
                        [
                            'label' => 'admin.settings.value',
                        ]
                    );
                } else {
                    $form->add(
                        'value',
                        'textarea',
                        [
                            'label' => 'admin.settings.value',
                            'attr'  => ['class' => 'ckeditor'],
                        ]
                    );
                }
                break;

            case 'int':
                $form->add(
                    'value',
                    IntegerType::class,
                    [
                        'label' => 'admin.settings.value',
                    ]
                );
                break;

            default:
                $form->add(
                    'value',
                    null,
                    [
                        'label' => 'admin.settings.value',
                    ]
                );
        }

        // Add Description field
        $form->add(
            'description',
            null,
            [
                'label'    => 'admin.settings.description',
                'required' => false,
            ]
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
