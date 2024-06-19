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
6. (Optionally) Configure the bundle
7. (Optionally) Enable lock protection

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

Proceed with the installation of the
[SettingsCoreBundle](https://lab.axioma.lv/symfony2/settings-core-bundle) as well,
as it is required by this bundle.

For MongoDB installation, the line above should be placed before  
`new Sonata\AdminBundle\SonataAdminBundle()` expression.  
This is because of compiler pass priority issue.

#### 5. Install new assets

```bash
php app/console assets:install web --symlink
```

#### 6. (Optionally) Configure the bundle

Here are all the available parameters and their default values.
Put the necessary configuration in `config/packages/axioma_settings.yaml` to keep them under version control.

```yaml
# config/packages/axioma_settings.yaml
axioma_settings_admin:
  group: services
  label: Settings
  # Ability to add new Setting
  allow_create: true
  # Ability to delete the Setting added by a user
  allow_delete: true
  # Ability to change the key of Setting added by a user
  allow_edit_key: true
  # Ability to delete the system Setting
  allow_delete_system: false
  # Ability to change the key of a system Setting
  allow_edit_key_system: false

axioma_settings_core:
  # configure the SettingsCoreBundle as needed
```

#### 7. (Optionally) Enable lock protection

Setting entity supports optimistic locking.
You can enable lock protection if you use SonataDoctrineORMAdminBundle.

```yaml
# config/packages/sonata_admin.yaml
sonata_admin:
    options:
        lock_protection: true
```
