<?php

namespace Neznaika0\CodeIgniterEnhancedConfig;

use CodeIgniter\Config\DotEnv;
use CodeIgniter\Test\CIUnitTestCase;
use Tests\Support\Config\Dashboard;
use Tests\Support\Config\Fail;
use Tests\Support\Config\Main;
use Tests\Support\Config\Project;

/**
 * @internal
 */
final class EnhancedRegistrarTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (new DotEnv(SUPPORTPATH))->load();
    }

    public function testDefaultBehaviorWithoutTrait(): void
    {
        $config = config(Main::class);

        $this->assertSame('CodeIgniter (registrar)', $config->appName);
        $this->assertSame(['en', 'ru'], $config->locales);
        $this->assertSame('CodeIgniter (env)', $config->appNameEnv);
        $this->assertSame(['by', 'fa', 'fr' => 'fr-FR', 'kz'], $config->localesEnv);
    }

    public function testTraitWithoutParametersInRegistrar(): void
    {
        $config = config(Dashboard::class);

        $this->assertSame('Dashboard (registrar)', $config->title);
        $this->assertSame(['users', 'payments', 'posts'], $config->widgets);
        $this->assertSame('Dashboard (env)', $config->titleEnv);
        $this->assertSame(['history', 'tests'], $config->widgetsEnv);
    }

    public function testTraitWithParametersInRegistrar(): void
    {
        $config = config(Dashboard::class);

        $this->assertSame('Dashboard (registrar)', $config->title);
        $this->assertSame(['users', 'payments', 'posts'], $config->widgets);
        $this->assertSame('Dashboard (env)', $config->titleEnv);
        $this->assertSame(['history', 'tests'], $config->widgetsEnv);
    }

    public function testIfPropertyHasAnyType(): void
    {
        $config = config(Project::class);

        // When the  property type is `mixed`, the final value may be unpredictable,
        // as it depends on the intermediate type.
        $this->assertSame('Any Value (env)', $config->anyValue);
        $this->assertSame(0, $config->anyValue2);
        $this->assertSame(0.0, $config->anyValue3);
    }

    public function testLogIfUseOldRegistrar(): void
    {
        $config = config(Fail::class);

        $this->assertLogged('warning', 'Registrar Tests\Support\Config\Registrar::Fail() does not accept $currentProperties parameter.');

        $this->assertSame('Failed (registrar)', $config->result);
        $this->assertSame('Error (env)', $config->status);
    }
}
