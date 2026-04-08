<?php

declare(strict_types=1);

namespace Neznaika0\CodeIgniterEnhancedConfig;

use CodeIgniter\Autoloader\FileLocatorInterface;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Exceptions\ConfigException;
use CodeIgniter\Exceptions\RuntimeException;
use Config\Modules;
use ReflectionClass;
use ReflectionMethod;

/**
 * @phpstan-require-extends BaseConfig
 * @mixin BaseConfig
 *
 * @property array<int, object> $registrars
 * @property bool               $didDiscovery
 * @property bool               $discovering
 * @property string             $registrarFile
 * @property Modules|null       $moduleConfig
 */
trait EnhancedRegistrarTrait
{
    /**
     * {@inheritDoc}
     *
     * Enhanced configuration property modification.
     *
     * This method extends the original registrar functionality by:
     * - Allowing full control over array values (insert, replace, remove, merge).
     * - Providing current config property values to registrar methods.
     * - Allows you to set up "all in one", without affecting most files.
     */
    protected function registerProperties()
    {
        if (static::$moduleConfig?->shouldDiscover('registrars') !== true) {
            return;
        }

        if (! static::$didDiscovery) {
            // Discovery must be completed before the first instantiation of any Config class.
            if (static::$discovering) {
                throw new ConfigException(
                    'During Auto-Discovery of Registrars,'
                    . ' "' . static::class . '" executes Auto-Discovery again.'
                    . ' "' . clean_path(static::$registrarFile) . '" seems to have bad code.',
                );
            }

            static::$discovering = true;

            /** @var FileLocatorInterface */
            $locator         = service('locator');
            $registrarsFiles = $locator->search('Config/Registrar.php');

            foreach ($registrarsFiles as $file) {
                // Saves the file for error message.
                static::$registrarFile = $file;

                $className = $locator->findQualifiedNameFromPath($file);

                if ($className === false) {
                    continue;
                }

                static::$registrars[] = new $className();
            }

            static::$didDiscovery = true;
            static::$discovering  = false;
        }

        $shortName = (new ReflectionClass($this))->getShortName();

        foreach (static::$registrars as $callable) {
            if (! method_exists($callable, $shortName)) {
                continue;
            }

            $method         = new ReflectionMethod($callable, $shortName);
            $parameterCount = $method->getNumberOfParameters();

            $properties = null;
            if ($parameterCount === 0) {
                $properties = $callable::$shortName();

                log_message('warning', sprintf(
                    'Registrar %s::%s() does not accept $currentProperties parameter.',
                    $callable::class,
                    $shortName,
                ));
            } elseif ($parameterCount === 1) {
                $properties = $callable::$shortName(get_object_vars($this));
            }

            if (! is_array($properties)) {
                throw new RuntimeException('Registrars must return an array of properties and their values.');
            }

            foreach ($properties as $property => $value) {
                if ($parameterCount === 0 && isset($this->{$property}) && is_array($this->{$property}) && is_array($value)) {
                    $this->{$property} = array_merge($this->{$property}, $value);

                    continue;
                }

                $this->{$property} = $value;
            }
        }
    }
}
