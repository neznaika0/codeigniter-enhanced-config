<?php

namespace Tests\Support\Config;

class Registrar
{
    /**
     * @param array<string, mixed> $currentProperties
     *
     * @return array<string, mixed>
     */
    public static function Project(array $currentProperties): array
    {
        return [
            'anyValue'  => '100500',
            'anyValue2' => 100500,
            'anyValue3' => 3.14,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function Main(): array
    {
        return [
            'appName'    => 'CodeIgniter (registrar)',
            'locales'    => ['ru'],
            'appNameEnv' => 'CodeIgniter (registrar)',
            'localesEnv' => ['fr' => 'fr-FR', 'kz'],
        ];
    }

    /**
     * @param array<string, mixed> $currentProperties
     *
     * @return array<string, mixed>
     */
    public static function Dashboard(array $currentProperties): array
    {
        return [
            'title'      => 'Dashboard (registrar)',
            'widgets'    => array_merge(['users', 'payments'], $currentProperties['widgets']),
            'titleEnv'   => 'Dashboard (registrar)',
            'widgetsEnv' => ['articles', 'tests'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function Fail(): array
    {
        return [
            'status' => 'Failed (registrar)',
            'result' => 'Failed (registrar)',
        ];
    }
}
