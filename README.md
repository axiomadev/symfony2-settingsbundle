Axioma Settings Bundle
======================

The Bundle adds support to manage your settings.

Documentation
-------------

This bundle uses Doctrine array cache to cache settings.
Axioma Ticket Bundle
======================

The Bundle adds simple ticket system to your application.

Features
-------------

    - Adds fully functional section to the SonataAdmin
    - Adds service "axioma.settings" to retreive settings from database

Installation
-------------
    1. Download SettingsBundle via composer
    2. Enable the Bundle
    3. Update database schema
    64. Install assets


    - Add line to the block "require":
        "axioma/ticket-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/ticket-bundle":{ "type":"git", "url":"git@lab.axioma.lv:symfony2/settingsbundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\SettingsBundle\SettingsBundle(),"

    - Update your database schema:
        php app/console doctrine:schema:update --force

    - Install new assets:
        php app/console assets:publish web --symlink
        
    - Use it
        $container->get('axioma.settings')->get('keyword', $defaultValue);

    Example for testing purposes available here: http://lab.axioma.lv/symfony2/ticketbundle/wikis/fixtures