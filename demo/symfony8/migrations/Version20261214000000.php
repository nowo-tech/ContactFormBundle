<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Bundle 2.1: per-locale legal links of the public consent (CF-LEGAL). Two nullable columns on the translation table,
 * the SQL the bundle's UPGRADING "To 2.1.0" lists.
 */
final class Version20261214000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add nowo_contact_form_translation.privacy_policy_url and terms_url (bundle 2.1).';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE nowo_contact_form_translation ADD privacy_policy_url VARCHAR(500) DEFAULT NULL');
        $this->addSql('ALTER TABLE nowo_contact_form_translation ADD terms_url VARCHAR(500) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE nowo_contact_form_translation DROP privacy_policy_url');
        $this->addSql('ALTER TABLE nowo_contact_form_translation DROP terms_url');
    }
}
