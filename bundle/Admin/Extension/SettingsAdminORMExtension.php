<?php

namespace Axioma\SettingsBundle\Admin\Extension;

use Sonata\AdminBundle\Admin\AbstractAdminExtension;
use Sonata\AdminBundle\Admin\AdminInterface;
use Sonata\AdminBundle\Datagrid\ProxyQueryInterface;

class SettingsAdminORMExtension extends AbstractAdminExtension
{
    /**
     * {@inheritdoc}
     */
    public function configureQuery(AdminInterface $admin, ProxyQueryInterface $query): void
    {
        $query->where('o.isVisible = :isVisible')->setParameter('isVisible', true);
    }
}
