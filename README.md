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

1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download TranslationBundle via composer
4. Enable the Bundle
5. Install assets
6. Update database schema
7. (Optionally) Change group for sonata dashboard
8. (Optionally) Change label for sonata dashboard
9. (Optionally) Change cache driver
10. Use it!

***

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
php app/console assets:publish web --symlink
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

#### 10. Use it!
You can use it in two ways. Directly from container or using twig extension.

Container:

```php
    $this->get('axioma.settings')->get('keywordFromDatabase', $defaultValue);
```

Twig:

```twig
    {{ get_setting('keywordFromDatabase', defaultValue) }}
```