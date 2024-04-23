<?php

namespace Axioma\SettingsBundle\Admin\Extension;

use Sonata\AdminBundle\Admin\AdminExtension;
use Sonata\AdminBundle\Admin\AdminInterface;
use Sonata\AdminBundle\Datagrid\ProxyQueryInterface;

class SettingsAdminMongoDBExtension extends AdminExtension
{
    /**
     * {@inheritdoc}
     */
    public function configureQuery(AdminInterface $admin, ProxyQueryInterface $query, $context = 'list')
    {
        $query->addOr($query->expr()->field('isVisible')->equals(true));
        $query->addOr($query->expr()->field('isVisible')->exists(false));
    }
}
