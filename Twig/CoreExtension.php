<?php

namespace Axioma\SettingsBundle\Twig;

use Symfony\Component\DependencyInjection\ContainerInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * Twig core extension
 */
class CoreExtension extends AbstractExtension
{
    /**
     * @var ContainerInterface
     */
    protected $container;

    /**
     * Construct
     *
     * @param ContainerInterface $container
     */
    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    /**
     * {@inheritDoc}
     */
    public function getFunctions()
    {
        return array(
            'get_setting' => new TwigFunction('getSetting')
        );
    }

    /**
     * {@inheritDoc}
     */
    public function getFilters()
    {
        return array(
            'trans_entity' => new TwigFilter('transEntity')
        );
    }

    /**
     * Get setting
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getSetting($key, $default = null)
    {
        return $this->container->get('axioma.settings')->get($key, $default);
    }


    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return 'settings_extension';
    }
}
