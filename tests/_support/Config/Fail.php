<?php

namespace Tests\Support\Config;

use CodeIgniter\Config\BaseConfig;
use Neznaika0\CodeIgniterEnhancedConfig\EnhancedRegistrarTrait;

class Fail extends BaseConfig
{
    use EnhancedRegistrarTrait;

    public mixed $status = 'Success (fail)';
    public mixed $result = 'Success (fail)';
}
