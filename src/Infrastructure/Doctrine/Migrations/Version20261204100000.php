<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Infrastructure\Doctrine\Migrations;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;
use Psr\Log\LoggerInterface;

/**
 * Menus in languages. Expand-only: every menu there is gets the site's
 * language, which stays the column's default, so code that does not know
 * languages keeps writing in it.
 */
final class Version20261204100000 extends AbstractMigration
{
    public function __construct(
        Connection $connection,
        LoggerInterface $logger,
        private readonly string $defaultLocale = 'en',
    ) {
        parent::__construct($connection, $logger);
    }

    public function getDescription(): string
    {
        return 'Menu: a language for menus, and the original a translation points to.';
    }

    public function up(Schema $schema): void
    {
        $table = $schema->getTable('menu');
        $table->addColumn('locale', Types::STRING, ['length' => 12, 'default' => $this->defaultLocale]);
        $table->addColumn('translation_of', Types::GUID, ['notnull' => false]);
        $table->addUniqueIndex(['translation_of', 'locale'], 'uniq_menu_translation');
    }

    public function down(Schema $schema): void
    {
        $table = $schema->getTable('menu');
        $table->dropIndex('uniq_menu_translation');
        $table->dropColumn('translation_of');
        $table->dropColumn('locale');
    }
}
