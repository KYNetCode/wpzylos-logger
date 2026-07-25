<?php

declare(strict_types=1);

namespace WPZylos\Framework\Logger;

use Psr\Log\LoggerInterface;
use WPZylos\Framework\Core\Contracts\ApplicationInterface;
use WPZylos\Framework\Core\ServiceProvider;

/**
 * Logger service provider.
 *
 * Registers the PSR-3 Logger with the container.
 *
 * @package WPZylos\Framework\Logger
 */
class LoggerServiceProvider extends ServiceProvider
{
    /**
     * {@inheritDoc}
     */
    public function register(ApplicationInterface $app): void
    {
        parent::register($app);

        $this->singleton(Logger::class, fn() => new Logger(
            $app->context(),
            null,
            defined('WP_DEBUG') && WP_DEBUG ? 'debug' : 'warning'
        ));

        $this->singleton(LoggerInterface::class, fn() => $this->make(Logger::class));
        $this->singleton('log', fn() => $this->make(Logger::class));
        $this->singleton('logger', fn() => $this->make(Logger::class));
    }
}
