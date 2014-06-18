Axioma Settings Bundle
======================

The Bundle adds support to manage your settings.

Documentation
-------------

This bundle uses Doctrine array cache to cache settings.

Features
-------------

    - Adds fully functional section to the SonataAdmin
    - Adds service "axioma.settings" to retreive settings from database

Installation
-------------
    1. Download SettingsBundle via composer
    2. Enable the Bundle
    3. Update database schema
    4. Install assets


    - Add line to the block "require":
        "axioma/settings-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/settings-bundle":{ "type":"git", "url":"git@lab.axioma.lv:symfony2/settingsbundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\SettingsBundle\SettingsBundle(),"

    - Update your database schema:
        php app/console doctrine:schema:update --force

    - Install new assets:
        php app/console assets:publish web --symlink

    - Set parameter 'axioma.settings.select_allow_add' to true (default = false) if allow adding for select setting is needed

    - Example of fixtures in FixtureExample/LoadSetting.php (notice: if you want to use 'file' setting then files should be in 'web/uploads/settings' folder)
        
    - Use it
        In php $container->get('axioma.settings')->get('keyword', $defaultValue);
        In twig {{ get_setting('keyword', defaultValue) }}

        It will return:
            - For text type: value
            - For select type: text of chosen option
            - For file: web path of file (i.e uploads/setting/filename.jpg)