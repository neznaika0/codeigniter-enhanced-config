<?php

namespace Tests\Support\Config;

use CodeIgniter\Config\BaseConfig;
use Neznaika0\CodeIgniterEnhancedConfig\EnhancedRegistrarTrait;

class Dashboard extends BaseConfig
{
    use EnhancedRegistrarTrait;

    public string $title = 'Panel (config)';

    /**
     * @var list<string>
     */
    public array $widgets = ['posts'];

    public string $titleEnv = 'Panel (config)';

    /**
     * @var list<string>
     */
    public array $widgetsEnv = ['posts'];
}
