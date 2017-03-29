Axioma Settings Bundle
======================

The Bundle adds support to manage your settings.

Features
-------------

- Adds fully functional section to the SonataAdmin
- This bundle uses Doctrine cache to cache settings. 
- Ability to get settings from container or in twig template

Preview
-------------
![Translation Bundle](http://cl.ly/image/0m341d2W3u44/Screenshot%202014-05-20%2016.57.01.png)

Installation
-------------

Prerequisites
1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download TranslationBundle via composer
4. Enable the Bundle
5. Install assets
6. Update database schema
7. (Optionally) Change group for sonata dashboard
8. (Optionally) Change label for sonata dashboard
9. (Optionally) Change cache driver
10. Config
11. Use it!

***

#### Prerequisites

You should have SonataAdminBundle installed and configured before using this bundle.

#### 1. Add line to the block "require":

```yaml
"axioma/settings-bundle": "dev-master"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "http://packages.axioma.lv"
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

#### 5. Install new assets

```bash
php app/console assets:install web --symlink
```

#### 6. Update database schema

```bash
php app/console doctrine:schema:update --force
```

#### 7. (Optionally) Add parameter to your services.yml

```yaml
axioma.settings.admin.group: 'Services'
```

#### 8. (Optionally) Add parameter to your services.yml

```yaml
axioma.settings.admin.label: 'Settings'
```

#### 9. (Optionally) Change cache driver
Add config to your services.yml and change class to any other available driver.

Available drivers: https://doctrine-orm.readthedocs.org/en/latest/reference/caching.html


```yaml
    axioma.settings.cache_provider:
        class: Doctrine\Common\Cache\ArrayCache
        calls:
            - [setNamespace, ['settings']]
```
#### 10. Config
1. Set parameter 'axioma.settings.select_allow_add' to true (default = false) if allow adding for select setting is needed
2. Set parameter 'axioma.settings.disable_create_new_action' to true (default = false) to disable "create new object" button
3. Set parameter 'axioma.settings.disable_delete_action' to true (default = false) to disable "delete object" button
4. Set parameter 'axioma.settings.allow_add_select_values' to false (default = true) to disallow add new values to select while in edit mode
5. Set parameter 'axioma.settings.allow_edit_key_value' to false (default = true) to disallow edit key value while in edit mode



#### 11. Use it!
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