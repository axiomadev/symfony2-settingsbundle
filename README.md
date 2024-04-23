Axioma Settings Bundle
======================

The Bundle adds support to manage your settings with SonataAdminBundle.

Features
-------------

- Adds fully functional section to the SonataAdminBundle.

Things to add:

In the old master branch there are some extra changes,  
but quality of the code is poor, so they need to be rewritten:

- Handling of Settings with multiple types.
- New Setting type: select. Ability to set available choices.
- New Setting type: file (actually image).

Possible improvements:

- Select2 integration.
- New HTML5 types: date, email, number.

Installation
-------------

Prerequisites
1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download SettingsBundle via composer
4. Enable the Bundle
5. Install assets
6. (Optionally) Change group for sonata dashboard
7. (Optionally) Change label for sonata dashboard
8. (Optionally) Enable lock protection 
9. Config

***

#### Prerequisites

You should have SonataAdminBundle installed and configured before using this bundle.

#### 1. Add line to the block "require":

```yaml
"axioma/settings-bundle": "^6.0"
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

#### 6. (Optionally) Add parameter to your services.yml

```yaml
axioma.settings.admin.group: 'Services'
```

#### 7. (Optionally) Add parameter to your services.yml

```yaml
axioma.settings.admin.label: 'Settings'
```

#### 8. (Optionally) Enable lock protection

Setting entity supports optimistic locking.
You can enable lock protection if you use SonataDoctrineORMAdminBundle.

```yaml
# config/packages/sonata_admin.yaml
sonata_admin:
    options:
        lock_protection: true
```

#### 9. Config

Here is all available parameters and their default values.  
 Put parameters in config.yml in order to keep them under version control. 

``` yaml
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
```
