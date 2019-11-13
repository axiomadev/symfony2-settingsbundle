<?php

namespace Axioma\SettingsBundle\Twig;

use Symfony\Component\DependencyInjection\ContainerInterface;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * Twig core extension
 */
class CoreExtension extends \Twig_Extension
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
            'get_setting' => new TwigFunction('get_setting', [$this, 'getSetting'])
        );
    }

    /**
     * {@inheritDoc}
     */
    public function getFilters()
    {
        return array(
            'trans_entity' => new TwigFilter('trans_entity', 'transEntity')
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