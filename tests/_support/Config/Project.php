<?php

namespace Tests\Support\Config;

use CodeIgniter\Config\BaseConfig;
use Neznaika0\CodeIgniterEnhancedConfig\EnhancedRegistrarTrait;

class Project extends BaseConfig
{
    use EnhancedRegistrarTrait;

    public mixed $anyValue  = 3.14;
    public mixed $anyValue2 = 'String (registrar)';
    public mixed $anyValue3 = ['one', 'two'];
}
