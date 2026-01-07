<?php

declare(strict_types=1);

namespace MyVendor\Swoole\Module;

use BEAR\Package\PackageModule;
use josegonzalez\Dotenv\Loader;
use Ray\Di\AbstractModule;

class AppModule extends AbstractModule
{
    /**
     * {@inheritdoc}
     */
    protected function configure(): void
    {
        $appDir = dirname(__DIR__, 2);
        $envFile = $appDir . '/.env';
        if (file_exists($envFile)) {
            /** @var Loader $loader */
            $loader = (new Loader($envFile))->parse();
            $loader->toEnv();
        }
        $this->install(new PackageModule());
    }
}
