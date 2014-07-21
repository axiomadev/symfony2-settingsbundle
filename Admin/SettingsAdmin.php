<?php

namespace Axioma\SettingsBundle\Admin;

use Axioma\SettingsBundle\EventListener\Doctrine\SettingsFormListener;
use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Route\RouteCollection;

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

    public function getTemplate($name)
    {
        switch ($name) {
            case 'edit':
                return 'SettingsBundle:Setting:edit.html.twig';
                break;
            default:
                return parent::getTemplate($name);
                break;
        }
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
                    'label' => 'admin.Settings.key',
                    'sortable' => false
                )
            )
            ->add(
                'value',
                null,
                array(
                    'label' => 'admin.Settings.value',
                    'sortable' => false,
                    'template' => 'SettingsBundle:Setting:value.html.twig'
                )
            )
            ->add(
                'description',
                null,
                array(
                    'label' => 'admin.Settings.description',
                    'sortable' => false
                )
            )
            ->add(
                '_action',
                '_action',
                array(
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
        $container = $this->getConfigurationPool()->getContainer();
        $allowAdd = $container->getParameter('axioma.settings.select_allow_add');
        $settingsService = $container->get('axioma.settings');
        $subject = $this->getSubject();

        $types = $settingsService->getTypes();
        if (!$subject->getId() && $allowAdd !== true) {
            unset($types['select']);
        }

        $allowEditKey = true;
        if((bool) $subject->getId()) {
            $allowEditKey = !$container->getParameter('axioma.settings.allow_edit_key_value');
        }

        if ($subject->getId()) {
            $types = array($subject->getType() => $types[$subject->getType()]);
        }

        $formMapper
            ->add(
                'key',
                null,
                array(
                    'label' => 'admin.Settings.key',
                    'read_only' => $allowEditKey,
                )
            )
            ->add(
                'type',
                'choice',
                array(
                    'label' => 'admin.Settings.type',
                    'choices' => $types,
                    'read_only' => (bool) $subject->getId(),
                    'attr' => array(
                        'class' => 'settings-type'
                    )
                )
            )
            ->add(
                'text',
                'text',
                array(
                    'label' => 'admin.Settings.text',
                    'mapped' => false,
                    'required' => false,
                    'data' => $subject->getId() && $subject->getType() == 'text' ? $subject->getValue() : '',
                    'attr' => array(
                        'class' => 'settings-text',
                    )
                )
            );

        $path = $subject->getId() ? '/' . $subject->getWebPath() : '';
        $required = !$subject->getId();
        $formMapper
            ->add(
                'file',
                'image',
                array(
                    'label' => 'admin.Settings.file',
                    'required' => $required,
                    'path' => $path,
                    'file_path' => '',
                    'attr' => array(
                        'class' => 'settings-file'
                    )
                )
            );

        if ($allowAdd === true || $subject->getId()) {
            $allowAddClass = $allowAdd === true ? 'select-allow-add' : '';
            $formMapper
                ->add(
                    'choice',
                    'choice',
                    array(
                        'label' => 'admin.Settings.choice',
                        'mapped' => false,
                        'required' => false,
                        'attr' => array(
                            'class' => 'settings-choice ' . $allowAddClass
                        ),
                        'choices' => $settingsService->getChoices($this->getSubject()),
                        'data' => $settingsService->getChosenOption($this->getSubject())
                    )
                );

            if ($allowAdd === true) {
                $formMapper
                    ->add(
                        'additional_choices',
                        'hidden',
                        array(
                            'label' => 'admin.Settings.additionalChoices',
                            'mapped' => false,
                            'attr' => array(
                                'class' => 'settings-additional-choices'
                            )
                        )
                    );
            }
        }

        $formMapper
            ->add(
                'description',
                null,
                array(
                    'label' => 'admin.Settings.description',
                    'required' => false
                )
            );

        $factory = $formMapper->getFormBuilder()->getFormFactory();
        $formMapper->getFormBuilder()->addEventSubscriber(
            new SettingsFormListener($factory, $settingsService, $subject)
        );
    }

    /**
     * {@inheritDoc}
     */
    public function prePersist($object)
    {
        $data = $this->getRequest()->request->all();
        $data = array_shift($data);

        $settingsService = $this->getConfigurationPool()->getContainer()->get('axioma.settings');

        if ($data['type'] == 'text' && $data['text']) {
            $object->setValue($data['text']);
        }

        if ($data['type'] == 'select' && $data['choice']) {
            $choices = array_merge(
                $settingsService->getChoices($object),
                json_decode($data['additional_choices'], true)
            );
            $chosenOption = array($data['choice'] => $choices[$data['choice']]);
            $object->setValue(
                json_encode(
                    array(
                        'options' => $choices,
                        'chosen_option' => $chosenOption
                    )
                )
            );
        }
    }

    /**
     * {@inheritDoc}
     */
    public function preUpdate($object)
    {
        $settingsService = $this->getConfigurationPool()->getContainer()->get('axioma.settings');

        $data = $this->getRequest()->request->all();
        $data = array_shift($data);

        if ($object->getPath() && $data['type'] != 'file') {
            $object->removeUpload();
            $object->setPath(null);
        }

        if ($data['type'] == 'text') {
            $object->setValue($data['text']);
        }

        if ($data['type'] == 'select') {
            $choices = $settingsService->getChoices($object);
            if (array_key_exists('additional_choices', $data) && $data['additional_choices']) {
                $choices = array_merge($choices, json_decode($data['additional_choices'], true));
            }

            $chosenOption = $data['choice'] ? array($data['choice'] => $choices[$data['choice']]) : '';
            $object->setValue(
                json_encode(
                    array(
                        'options' => $choices,
                        'chosen_option' => $chosenOption
                    )
                )
            );
        }

        if ($data['type'] == 'file') {
            $object->setValue(null);
        }

        /** @var $object \Axioma\Entity\Setting */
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
        $settingsContainer = $this->getConfigurationPool()->getContainer();
        if ($settingsContainer->getParameter('axioma.settings.disable_create_new_action')) {
            $collection->remove('create');
        }

        if ($settingsContainer->getParameter('axioma.settings.disable_delete_action')) {
            $collection->remove('delete');
        }
    }
}