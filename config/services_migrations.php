<?php

declare(strict_types=1);

use AlexandreBulete\DddMenuBundle\Infrastructure\Doctrine\Migrations\Version20261127100000;
use AlexandreBulete\DddMenuBundle\Infrastructure\Doctrine\Migrations\Version20261204100000;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

/**
 * Loaded only when DoctrineMigrationsBundle is enabled. Listed one by one,
 * never scanned: a stray class must not turn into a schema change.
 */
return static function (ContainerConfigurator $container): void {
    $services = $container->services();
    $services->defaults()
        ->autowire()
        ->tag('doctrine_migrations.migration');

    $services->set(Version20261127100000::class);
    // Gives the menus there are the site's language.
    $services->set(Version20261204100000::class)->arg('$defaultLocale', '%kernel.default_locale%');
};
