<?php

namespace Axioma\SettingsBundle\Tests;

use Axioma\SettingsBundle\Admin\SettingsAdmin;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function testSuccess(): void
    {
        $this->assertTrue(class_exists(SettingsAdmin::class));
    }
}
