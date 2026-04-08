<?php

namespace Tests\Support\Config;

use CodeIgniter\Config\BaseConfig;

class Main extends BaseConfig
{
    public string $appName = 'CodeIgniter (config)';

    /**
     * @var list<string>
     */
    public array $locales = ['en'];

    public string $appNameEnv = 'CodeIgniter (config)';

    /**
     * @var array<int|string, string>
     */
    public array $localesEnv = ['by', 'fa'];
}
