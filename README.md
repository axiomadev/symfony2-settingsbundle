Axioma Settings Bundle
======================

The Bundle adds support to manage your settings.

Features
-------------

- Adds fully functional section to the SonataAdmin
- This bundle uses PSR-6 to cache settings. 
- Ability to get settings from container or in twig template

Things to add:

In the old master branch there are some extra changes,  
but quality of the code is poor, so they need to be rewritten:

- Handling of Settings with multiple types.
- New Setting type: select. Ability to set available choices.
- New Setting type: file (actually image).

Possible improvements:

- Select2 integration.
- New HTML5 types: date, email, number.

Preview
-------------
![Settings Bundle](http://cl.ly/image/0m341d2W3u44/Screenshot%202014-05-20%2016.57.01.png)

Installation
-------------

Prerequisites
1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download SettingsBundle via composer
4. Enable the Bundle
5. Install assets
6. Update database schema
7. (Optionally) Change group for sonata dashboard
8. (Optionally) Change label for sonata dashboard
9. (Optionally) Enable lock protection
10. (Optionally) Change cache adapter
11. Config
12. Use it!

***

#### Prerequisites

You should have SonataAdminBundle installed and configured before using this bundle.

#### 1. Add line to the block "require":

```yaml
"axioma/settings-bundle": "^5.2.0"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "https://packages.axioma.lv"
        }
    ]
}
```

#### 3. Run composer

```bash
composer update axioma/settings-bundle
```

#### 4. Enable bundles in AppKernel.php

```php
new Axioma\SettingsBundle\SettingsBundle(),
```

For MongoDB installation, the line above should be placed before  
`new Sonata\AdminBundle\SonataAdminBundle()` expression.  
This is because of compiler pass priority issue.

#### 5. Install new assets

```bash
php app/console assets:install web --symlink
```

#### 6. Update database schema

```bash
php app/console doctrine:schema:update --force
```

For MongoDB installation, run the following instead of above command:

```bash
php app/console doctrine:mongodb:schema:update --force
```

#### 7. (Optionally) Add parameter to your services.yml

```yaml
axioma.settings.admin.group: 'Services'
```

#### 8. (Optionally) Add parameter to your services.yml

```yaml
axioma.settings.admin.label: 'Settings'
```

#### 9. (Optionally) Enable lock protection

Setting entity supports optimistic locking.
You can enable lock protection if you use SonataDoctrineORMAdminBundle.

```yaml
# config/packages/sonata_admin.yaml
sonata_admin:
    options:
        lock_protection: true
```

#### 10. (Optionally) Change cache adapter
By default, the in-memory ArrayAdapter is used.  
Add config to your services.yml and change class to any other available adapter.

Available adapters: https://symfony.com/doc/5.4/components/cache.html#available-cache-adapters

```yaml
    axioma.settings.cache_provider:
        class: Symfony\Component\Cache\Adapter\FilesystemAdapter
        arguments:
            $namespace: settings
```

In Symfony, you can use the pre-configured adapters:

```yaml
# config/packages/cache.yaml
framework:
    cache:
        app: cache.adapter.filesystem
    pools:
        settings.cache:
            adapter: cache.app
```

```yaml
    axioma.settings.cache_provider:
        alias: settings.cache
```

#### 11. Config

Here is all available parameters and their default values.  
 Put parameters in config.yml in order to keep them under version control. 

``` yaml
    # Class used to keep one setting.
    # If you use ODM, change to "Axioma\SettingsBundle\Document\Setting".
    axioma.settings.class: Axioma\SettingsBundle\Entity\Setting
    # Use "orm" for entity manager or "odm" for document manager.
    axioma.settings.manager_type: orm
    axioma.settings.admin.group: 'Сервисы'
    axioma.settings.admin.label: 'Настройки'
    # Ability to add new Setting.
    axioma.settings.allow_create: true
    # Ability to delete setting added by user.
    axioma.settings.allow_delete: true
    # Ability to change key of setting added by user.
    axioma.settings.allow_edit_key: true
    # Ability to delete system setting.
    axioma.settings.allow_delete_system: false
    # Ability to change key of system setting.
    axioma.settings.allow_edit_key_system: false
    # Default amount of seconds to store settings in cache. Set to zero to store infinitely.
    axioma.settings.cache.lifetime: 3600
```

If you are using MongoDB, please add the following parameters:

``` yaml
    axioma.settings.class: Axioma\SettingsBundle\Document\Setting
    axioma.settings.manager_type: odm
```

#### 12. Use it!
You can use it in two ways. Directly from container or using twig extension.


Container:

```php
    $this->get('axioma.settings')->get('keywordFromDatabase', $defaultValue);
```

Twig:

```twig
    {{ get_setting('keywordFromDatabase', defaultValue) }}
```


- Example of fixtures in FixtureExample/LoadSetting.php (notice: if you want to use 'file' setting then files should be in 'web/uploads/settings' folder)

- Use it
    1. In php $container->get('axioma.settings')->get('keyword', $defaultValue);
    2. In twig default {{ get_setting('keyword', defaultValue) }}
    3. In twig for type "select" get key {{ get_setting('keyword') }}
    4. In twig for type "select" get key value {{ get_select_setting('keyword') }}


    It will return:
        - For text type: value
        - For select type: text of chosen option
        - For file: web path of file (i.e uploads/setting/filename.jpg)
        
Warning
-------------

- When use fixtures or create new record do not use 0 as key ( start from 1 and >1 ), because json_encode strip zero key and record will crashed