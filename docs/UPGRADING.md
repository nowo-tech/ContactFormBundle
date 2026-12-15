# Upgrading

This document describes how to upgrade between versions of Contact Form Bundle.

## Table of contents

- [Unreleased](#unreleased)
- [To 2.1.1](#to-211)
- [To 2.1.0](#to-210)
- [To 2.0.3](#to-203)
- [To 2.0.2](#to-202)
- [To 2.0.1](#to-201)
- [To 2.0.0](#to-200)
  - [Before you upgrade](#before-you-upgrade)
  - [The private entity manager is the only mode](#the-private-entity-manager-is-the-only-mode)
  - [Removed](#removed)
  - [Private manager only](#private-manager-only)
  - [1.x support](#1x-support)
- [To 1.13.1](#to-1131)
- [To 1.13.0](#to-1130)
- [To 1.13.0](#to-1130-1)
  - [The submission → form foreign key (MySQL / MariaDB)](#the-submission--form-foreign-key-mysql--mariadb)
  - [The private entity manager notice](#the-private-entity-manager-notice)
  - [Reading the host-flush probe](#reading-the-host-flush-probe)
  - [Opting in: what changes](#opting-in-what-changes)
  - [Preparing for 2.0](#preparing-for-20)
- [To 1.12.1](#to-1121)
- [To 1.12.0](#to-1120)
  - [Admin edits: row version (REQ-RUNTIME-003 rule 4)](#admin-edits-row-version-req-runtime-003-rule-4)
- [To 1.11.1](#to-1111)
- [To 1.11.0](#to-1110)
- [To 1.10.0](#to-1100)
- [To 1.9.0](#to-190)
- [To 1.8.2](#to-182)
- [To 1.8.1](#to-181)
- [To 1.8.0](#to-180)
- [To 1.7.1](#to-171)
- [To 1.7.0](#to-170)
- [To 1.6.4](#to-164)
- [To 1.6.3](#to-163)
- [To 1.6.2](#to-162)
- [To 1.6.1](#to-161)
- [To 1.6.0](#to-160)
  - [Security hardening](#security-hardening)
  - [Template contract](#template-contract)
- [To 1.5.1](#to-151)
- [To 1.5.0](#to-150)
- [To 1.4.1](#to-141)
- [To 1.4.0](#to-140)
- [To 1.3.2](#to-132)
- [To 1.3.1](#to-131)
- [To 1.3.0](#to-130)
- [To 1.2.0](#to-120)
- [To 1.1.3](#to-113)
- [To 1.1.2](#to-112)
- [To 1.1.1](#to-111)
- [To 1.1.0](#to-110)
- [To 1.0.23](#to-1023)
- [From 1.0.21 to 1.0.22](#from-1021-to-1022)
- [From 1.0.20 to 1.0.21](#from-1020-to-1021)
- [1.0.20 (2026-08-20)](#1020-2026-08-20)
  - [Public dynamic forms use FormKit `contact_form` profile](#public-dynamic-forms-use-formkit-contact_form-profile)
- [1.0.19 (2026-08-20)](#1019-2026-08-20)
- [1.0.18 (2026-08-19)](#1018-2026-08-19)
- [1.0.17 (2026-08-19)](#1017-2026-08-19)
- [1.0.16 (2026-08-19)](#1016-2026-08-19)
- [1.0.15 (Symfony 8 demos / Hot Reload 1.4)](#1015-symfony-8-demos--hot-reload-14)
- [1.0.14 (2026-08-04)](#1014-2026-08-04)
  - [UiKitBundle (admin UI)](#uikitbundle-admin-ui)
  - [FormKitBundle (admin forms)](#formkitbundle-admin-forms)
  - [Twig Extra Bundle (REQ-TWIG-004)](#twig-extra-bundle-req-twig-004)
  - [Clock](#clock)
  - [Twig-CS-Fixer (maintainers)](#twig-cs-fixer-maintainers)
- [1.0.13 (2026-07-30)](#1013-2026-07-30)
- [1.0.12 (2026-07-29)](#1012-2026-07-29)
- [1.0.11 (2026-07-28)](#1011-2026-07-28)
- [1.0.10 (2026-07-27)](#1010-2026-07-27)
- [1.0.9 (2026-07-27)](#109-2026-07-27)
- [1.0.8 (2026-07-24)](#108-2026-07-24)
- [1.0.7 (2026-07-22)](#107-2026-07-22)
- [1.0.6 (2026-07-22)](#106-2026-07-22)
- [1.0.5 (2026-07-20)](#105-2026-07-20)
- [1.0.4 (2026-07-20)](#104-2026-07-20)
- [1.0.3 (2026-07-20)](#103-2026-07-20)
- [1.0.2 (2026-07-13)](#102-2026-07-13)
- [1.0.1 (2026-07-13)](#101-2026-07-13)
- [1.0.0 (2026-07-13)](#100-2026-07-13)
  - [Fresh install checklist](#fresh-install-checklist)
  - [Optional integrations](#optional-integrations)

## Unreleased

## To 2.1.1

From **2.1.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 2.1.0

From **2.0.3**:

```bash
composer update nowo-tech/contact-form-bundle
```

**Schema change: add two nullable columns before you deploy** (the bundle ships no migrations; the mapped
`ContactFormTranslation` selects them, so every page that reads a form fails until they exist). Generate the migration
(`php bin/console doctrine:migrations:diff`, with `--em=<name>` when you use `doctrine.entity_manager`) or run
`doctrine:schema:update --force` where you use that. On MySQL 8.4, MariaDB 11.4, PostgreSQL 16 and SQLite it is (table
prefix included if you set one):

```sql
ALTER TABLE nowo_contact_form_translation ADD privacy_policy_url VARCHAR(500) DEFAULT NULL;
ALTER TABLE nowo_contact_form_translation ADD terms_url VARCHAR(500) DEFAULT NULL;
```

Do not fill them: null keeps the 2.0 behaviour (the form-level privacy URL). The migration is safe to run before the new
code is deployed (the old code ignores the columns), so run it first on a rolling deploy. A host that maps the entities
itself with the shipped XML (`doctrine-xml/`) gets the same fields there. The demo carries it as
`demo/symfony8/migrations/Version20261214000000.php`.

Nothing else changes until you opt in: without the new `consent.*` options and with the new columns empty, the public
consent renders byte-for-byte what 2.0.3 rendered.

What is new (all opt-in, see [CONFIGURATION](CONFIGURATION.md#consent-legal-links-per-locale)):

- `consent.privacy_route` / `consent.terms_route` / `consent.route_locale_parameter`: legal links generated for the
  request locale. Precedence: route > translation URL > form URL (privacy); route > translation URL (terms).
- `ContactFormTranslation::getPrivacyPolicyUrl()` / `getTermsUrl()` (http(s) only), edited in the admin translation
  tabs.
- `consent.label_key` / `consent.label_domain`: one consent sentence with `%privacy_url%` and `%terms_url%`.

**Moving a host partial to `label_key`.** A host that rendered its own consent with
`'…'|trans({'%privacy_url%': path(…)})` and `label_html: true`, and `<a href="%privacy_url%">…</a>` in the translation,
must rewrite the translation: the kit escapes the sentence and replaces each placeholder by a whole link. Write
`'… He leído la %privacy_url% y los %terms_url%.'`; the link texts come from `privacyPolicyText` (same locale) or
`nowo_contact_form.public.privacy_link_text` / `terms_link_text`, which you can override in
`translations/NowoContactFormBundle.<locale>.yaml`. Then delete the partial and include
`@NowoContactFormBundle/public/_form_fields.html.twig`.

**Custom templates** that copy `public/_form_fields.html.twig` keep working (they read `contactForm.privacyPolicyUrl`
as before) but ignore the new sources: read `nowo_contact_form_privacy_link(contactForm, translation)` instead to get
the route and translation URLs.

**Services.** `DynamicContactFormBuilder` has a new last constructor argument, `?ContactFormConsentLabelRenderer
$consentLabelRenderer = null` (autowired; null keeps the 2.0 label). New services: `ContactFormLegalLinkResolver`,
`ContactFormConsentLabelRenderer`, `ContactFormConsentTwigExtension`, and `ContactFormConsentRoutesCacheWarmer` (only
with a route configured). New exception: `ContactFormConsentConfigurationException` (a `LogicException`).

## To 2.0.3

From **2.0.2**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 2.0.2

From **2.0.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 2.0.1

From **2.0.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 2.0.0

From **1.13.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

From **1.13.x** (2.0.0):

```bash
composer require nowo-tech/contact-form-bundle:^2.0 -W
```

2.0 contains only changes that 1.x announced through deprecation notices: an application that runs the last 1.x
minor without deprecation notices from this bundle upgrades without code changes. After 2.0.0 is released, the 1.x
line receives security fixes for 6 months: fixes rated Moderate and above are backported to the last 1.x minor;
Low ones are fixed in 2.x only.

This list corrects the "Preparing for 2.0" list of 1.13.0: it also removes the 1.6 Web UI keys and Twig globals and
the 1.7 `client_id` column, which 1.x deprecated (with runtime notices and in "To 1.6.0" / "To 1.7.0") but 1.13.0 did
not list.

### Before you upgrade

On 1.13, with deprecations logged (Symfony profiler, the `deprecation` log channel, PHPUnit's deprecation report),
clear every notice of this bundle:

1. **Backfill `client_reference` from `client_id`, before any schema migration (data loss otherwise).** 2.0 no longer
   maps nor reads the INTEGER `client_id` column (deprecated since 1.7), and `doctrine:migrations:diff` proposes
   `ALTER TABLE nowo_contact_submission DROP client_id`. **A submission written before 1.7 whose client id is only in
   `client_id` loses its client link for good when that column is dropped without the backfill.** Run the 1.7
   backfill on 1.13 (table name with your `doctrine.table_prefix`, if any):

   ```sql
   -- PostgreSQL / SQLite
   UPDATE nowo_contact_submission SET client_reference = CAST(client_id AS VARCHAR(64)) WHERE client_id IS NOT NULL AND client_reference IS NULL;
   -- MySQL / MariaDB
   UPDATE nowo_contact_submission SET client_reference = CAST(client_id AS CHAR(64)) WHERE client_id IS NOT NULL AND client_reference IS NULL;
   ```

   Or, after `composer require` and **before** running the migration, run the command 2.0 ships for it (on the
   bundle's connection and table prefix):

   ```bash
   php bin/console nowo:contact-form:backfill-client-reference --dry-run   # counts the rows to copy
   php bin/console nowo:contact-form:backfill-client-reference
   ```

   On MySQL and MariaDB the single `UPDATE` (no index) locks rows and gaps until it commits, so concurrent form
   submissions may answer with a lock conflict meanwhile: run it in a quiet moment on large tables.

   Both are idempotent: they only fill an empty `client_reference`, never overwrite one, and a second run changes
   nothing. The command runs one `UPDATE` (all rows or, on a failure, none), reports a lock conflict as "run the
   command again", and fails if a row is still left (for example a 1.x process still writing `client_id`): run it
   again before the migration. It does nothing once the column is gone. Then generate and run the migration: the only
   schema change of 2.0 is the `client_id` drop.
2. The 1.13 notices, `Not setting "nowo_contact_form.doctrine.private_entity_manager" is deprecated: contact form
   writes flush the application's entity manager, including its own pending changes. [...]` and `Setting
   "nowo_contact_form.doctrine.private_entity_manager" to false is deprecated: [...]`, and every probe line
   `Your pending changes to App\X were flushed by NowoContactFormBundle; 2.0 no longer does.` Each class a probe line
   names is a change of yours that only reached the database through a contact form write: make that code flush its
   own changes (see [Reading the host-flush probe](#reading-the-host-flush-probe)), then set
   `private_entity_manager: true` on 1.13 and check your application. In 2.0 that key is a deprecated no-op; remove it.
3. The 1.8 upload-port notices, `The "Nowo\ContactFormBundle\Service\ContactFormFileUploadHandlerInterface" service
   alias is deprecated, use "Nowo\ContactFormBundle\Upload\ContactFormFileUploaderInterface" instead.` and `Storing
   contact form files through "...\ContactFormFileUploadHandlerInterface" is deprecated, implement
   "...\ContactFormFileUploaderInterface" instead; removed in 2.0.`: move your uploader (and any decorator of it) to
   `ContactFormFileUploaderInterface::store(UploadedContactFile, ContactFormFileTarget)` (see [To 1.8.0](#to-180)).
4. The 1.6 layout notice, `The layout "..." does not render the UiKit canonical blocks (nowo_ui_page_header,
   nowo_ui_content, ...); it is wrapped in a deprecated bridge. [...]`: render the canonical blocks in your
   `web_ui.layout_template` (or extend `@NowoUiKit/layout/admin.html.twig`), or set it to `null` to use
   `nowo_ui_kit.layouts.admin` (see [TEMPLATES.md](TEMPLATES.md)).
5. The 1.6 key notices, `The "nowo_contact_form.admin_route_prefix" option is deprecated, use
   "nowo_contact_form.web_ui.path_prefix" instead (REQ-UI-003).`, `The "nowo_contact_form.web_ui.css_framework" option
   is deprecated, set "nowo_ui_kit.css_framework" instead (REQ-UI-003).` and `The "nowo_contact_form.web_ui.icon_set"
   option is deprecated, set "nowo_ui_kit.icon_set" instead (REQ-UI-003).`; and any template of yours that reads
   `nowo_contact_form_layout_template`, `nowo_contact_form_css_framework` or `nowo_contact_form_icon_set` (read
   `nowo_ui_layout` and `nowo_ui_kit.*` instead).
6. Code that calls `ContactSubmissionNotification::getSubmission()`, `ContactSubmission::getClientId()` /
   `setClientId()`, or extends a class marked `@final since 1.5`.

### The private entity manager is the only mode

| 1.13 setting | 2.0 |
|---|---|
| neither `doctrine.private_entity_manager` nor `doctrine.entity_manager` (the bundle flushed your default manager) | the private entity manager on your default manager's connection, mapping and listeners; same tables; your manager is never flushed by the bundle |
| `private_entity_manager: true` (no dedicated manager) | the same; the key is a deprecated no-op (notice `The "nowo_contact_form.doctrine.private_entity_manager" option has no effect since 2.0 [...]`): remove it; removed in 3.0 |
| `private_entity_manager: false` | **container build error**: remove the key |
| `entity_manager: <a dedicated manager>` (the DDD option) | unchanged: the bundle uses that manager, no notice |
| `entity_manager: <your default manager's name>` (host mode in 1.x) | the private entity manager on it |
| `private_entity_manager: true` + `entity_manager: <a dedicated manager>` | unchanged from 1.13: the private manager on the dedicated one (deprecated key). **Not a no-op here**: do not remove the key just because of the notice, or that manager is flushed directly, including your pending changes on it. Keep it until 3.0 |

There is no option to keep the 1.x behaviour: no 2.0 setting lets a contact form write flush your manager.

### Removed

| Removed | Deprecated since | Replacement |
|---|---|---|
| host mode (the bundle flushing your entity manager), its two notices and the host-flush probe; `Doctrine\ContactFormHostFlushReporter` (internal) | 1.13 | the private entity manager (above); `$hostFlushReporter` constructor arguments stay, ignored, until 3.0 |
| `doctrine.private_entity_manager: false` | 1.13 | remove the key (`true` is a deprecated no-op until 3.0) |
| `Service\ContactFormFileUploadHandlerInterface`, its service alias, `NullContactFormFileUploadHandler::upload()` | 1.8 | `Upload\ContactFormFileUploaderInterface` (alias, decorate or `file_upload.service`) |
| `ContactSubmissionNotification::getSubmission()` | 1.8 | `getSubmissionId()`, `getLocale()`, `getClientReference()`, `getClientLabel()`, `getCreatedAt()` |
| legacy admin layout bridge `@NowoContactFormBundle/admin/_legacy_layout.html.twig`, `ContactFormPages::LEGACY_ADMIN_BRIDGE` | 1.6 | a layout with the UiKit canonical blocks, or `web_ui.layout_template: null` |
| `admin_route_prefix` | 1.6 | `web_ui.path_prefix` |
| `web_ui.css_framework`, `web_ui.icon_set` | 1.6 | `nowo_ui_kit.css_framework`, `nowo_ui_kit.icon_set` |
| Twig globals `nowo_contact_form_layout_template`, `nowo_contact_form_css_framework`, `nowo_contact_form_icon_set`; `ContactFormAdminTwigExtension::GLOBAL_*` | 1.6 | `nowo_ui_layout`, `nowo_ui_kit.*` |
| `ContactSubmission::$clientId` (INTEGER `client_id` column), `getClientId()`, `setClientId()`, the `client_id` fallback of `getClientReference()` | 1.7 | `client_reference`, `getClientReference()` / `setClientReference()` (backfill first, above) |
| `ClientReferenceCollationListener::postGenerateSchemaTable()` (internal no-op) | 1.13 | none needed |
| `@final since 1.5` classes become `final`: `DependencyInjection\Configuration`, the admin and public controllers, the form types | 1.5 | decorate or replace the services |

A leftover removed key fails the container build with what to set instead. A removed upload port fails the build too,
also when Symfony would drop it silently: a class of yours that still implements
`ContactFormFileUploadHandlerInterface` (it can no longer be loaded), an alias or `#[AsAlias]` of that id, and an
`#[AsDecorator]` of it (also with `onInvalid: IGNORE`). The message names the service and the replacement. The hook a
decorator of the removed port used (antivirus, quarantine) is a decorator of `ContactFormFileUploaderInterface`: it
receives the validated `UploadedContactFile` and its `ContactFormFileTarget`. A configured `web_ui.layout_template`
without the UiKit canonical blocks fails when the first admin page renders (`LogicException` naming the layout).

There is no Composer change: same PHP, Symfony, Doctrine and database ranges.

### Private manager only

What 1.13's [Opting in: what changes](#opting-in-what-changes) listed now applies to every host without a dedicated
`doctrine.entity_manager`:

- **Your pending changes are no longer flushed by the bundle.** A change of yours that was only stored because a
  contact form write flushed your manager is no longer stored: typically in a listener of
  `ContactSubmissionCreatedEvent` or `ContactSubmissionsDeletedEvent`, a notifier, file uploader or other port of
  yours, or code that changes an entity and then calls `record()` or another contact form service. That code must
  flush (commit) its own change. The 1.13 probe lines are the list of such classes.
- **The reverse is not reported by any probe:** host code that loads a bundle row through the bundle's repository
  services (`ContactFormRepository`, `getRepository(ContactForm::class)`, which read through the private manager),
  changes it and flushes its own manager saves nothing: the private manager drops it at the end of the request,
  message or command with only a warning. Change bundle rows through the bundle's admin and services, or through
  `nowo_contact_form.entity_manager` and flush that.
- Do not `persist()` or `flush()` bundle entities through your manager. A contact form your manager loaded (a route
  value resolver, `find()`) and handed to `ContactSubmissionProcessor::process()` is re-loaded by id in the private
  manager (never inserted again); a form that was never stored fails with `ContactFormNotFoundException`.
- An entity of yours with a to-one association to a bundle entity (for example `ContactForm`) must point at an object
  of your manager: `$entityManager->getReference(ContactForm::class, $id)` (or an entity your manager loaded), never
  one returned by the bundle's repositories or services.
- The private manager only writes the bundle's entities: an entity of yours persisted or loaded through
  `nowo_contact_form.entity_manager` makes the next contact form write fail with a `LogicException` before anything
  is written. Persist and flush your entities through your own manager.
- Listeners of `ContactSubmissionCreatedEvent` receive entities of the private manager: read them, do not persist,
  remove or flush them through your manager.
- The connection is shared: a transaction you open around `record()` includes the submission (savepoint), and your
  rollback undoes it. DBAL 3 with `use_savepoints` off: turn savepoints on.
- A failed contact form write closes only the private manager (replaced on the next use); your manager stays open. The
  private manager is dropped at every request, Messenger message and console command boundary and at `kernel.reset`
  (FrankenPHP worker mode with the kernel reset off included).
- A port of yours whose correctness depended on the bundle's flush (a custom implementation that only changed a
  managed row) must commit its own change.

### 1.x support

The 1.x line receives security fixes for 6 months after 2.0.0: Moderate and above are backported to the last 1.x
minor (1.13) as a patch release; Low ones are fixed in 2.x only, with the advice to upgrade. Advisories name both
lines ([SECURITY](../.github/SECURITY.md)).

## To 1.13.1

From **1.13.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.13.0

From **1.12.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.13.0

From **1.12.x**:

```bash
composer update nowo-tech/contact-form-bundle nowo-tech/transaction-doctrine
```

1.13.0 is the last 1.x minor before 2.0. Without configuration it behaves as 1.12. It adds the
`doctrine.private_entity_manager` opt-in, a deprecation notice for the default that 2.0 flips, and a host-flush probe
that lists what that flip would change for your application. It requires `nowo-tech/transaction-doctrine` ^1.9.1.
It also fixes the generated schema on MySQL / MariaDB (below): check your database once.

### The submission → form foreign key (MySQL / MariaDB)

From 1.7.0 to 1.12.1, on MySQL and MariaDB with `doctrine/dbal` 4.5 or later, the schema the bundle generated
(`doctrine:schema:update`, `doctrine:migrations:diff`) had no foreign key from `nowo_contact_submission.form_id` to
`nowo_contact_form` and no index on `form_id`. A migration generated then may have dropped them. Without the key,
deleting a form leaves its submissions and their values (personal data) behind, and the retention cleanup, which walks
the submissions of each form, never purges them. PostgreSQL and SQLite were not affected.

1.13.0 generates the key again, so your next `doctrine:migrations:diff` adds it. It cannot be added while orphaned
rows exist, so first look for them (table names with your `doctrine.table_prefix`, if any):

```sql
SELECT s.id, s.form_id, s.created_at
FROM nowo_contact_submission s
LEFT JOIN nowo_contact_form f ON f.id = s.form_id
WHERE f.id IS NULL;
```

Delete them (their values go with them through `nowo_contact_submission_value`'s own `ON DELETE CASCADE` key), or
point them at an existing form if you must keep them:

```sql
DELETE s FROM nowo_contact_submission s
LEFT JOIN nowo_contact_form f ON f.id = s.form_id
WHERE f.id IS NULL;
```

Then add the index and the key (what `doctrine:migrations:diff` generates without a table prefix; the same SQL on
MySQL 8.4 and MariaDB 11.4):

```sql
CREATE INDEX IDX_727458905FF69B7D ON nowo_contact_submission (form_id);
ALTER TABLE nowo_contact_submission ADD CONSTRAINT FK_727458905FF69B7D FOREIGN KEY (form_id) REFERENCES nowo_contact_form (id) ON DELETE CASCADE;
```

Skip the statements whose index or key already exists (`SHOW CREATE TABLE nowo_contact_submission`).

### The private entity manager notice

Without `doctrine.entity_manager` (or with it naming your default entity manager, which is the same manager),
building the container now logs one of two notices. With
`doctrine.private_entity_manager` not set:

> Not setting "nowo_contact_form.doctrine.private_entity_manager" is deprecated: contact form writes flush the
> application's entity manager, including its own pending changes. 2.0 defaults to true: a private entity manager on
> the same connection and tables that never flushes them. Opt in now with "nowo_contact_form: { doctrine: {
> private_entity_manager: true } }", or set doctrine.entity_manager to a dedicated manager (see UPGRADING.md "To
> 1.13.0").

With `doctrine.private_entity_manager: false`:

> Setting "nowo_contact_form.doctrine.private_entity_manager" to false is deprecated: contact form writes flush the
> application's entity manager, including its own pending changes. 2.0 removes the option; the private entity manager
> (same connection and tables) becomes the only mode unless you set doctrine.entity_manager. Opt in now with
> "nowo_contact_form: { doctrine: { private_entity_manager: true } }" (see UPGRADING.md "To 1.13.0").

What it means: today every contact form write (a public submission, `ContactSubmissionRecorderInterface::record()`,
an admin save or delete, the retention cleanup) flushes your default entity manager. Anything your code had left
pending there is written by that flush too. In 2.0 the bundle writes its rows through a private manager and never
flushes your pending changes.

To opt in now (the tables, the connection and the mapping do not change; no migration):

```yaml
nowo_contact_form:
    doctrine:
        private_entity_manager: true
```

`private_entity_manager: false` keeps the 1.x behaviour for now, with its own notice and the probe: 2.0 removes the
option, so no mode flushes your manager any more. A host with `doctrine.entity_manager` naming a dedicated manager
(the DDD option) gets neither notice nor probe: the bundle already never flushes your default manager, and that option
stays in 2.0. `doctrine.entity_manager` naming your default manager is host mode: the notice and the probe apply.

### Reading the host-flush probe

While the bundle flushes your manager (`private_entity_manager` unset or false, without `doctrine.entity_manager`), it
calls the host-flush probe of nowo-tech/transaction-doctrine right before
each of its flushes. Every entity class outside `Nowo\ContactFormBundle\Entity` with pending changes in the flushed
manager (a scheduled insert or delete, a changed field, association or collection) triggers one deprecation per
request, message or command:

> Your pending changes to App\Entity\Order were flushed by NowoContactFormBundle; 2.0 no longer does.

The bundle never changes your entities itself, so every class listed is your application's own work that relies on a
contact form write to reach the database. Read the collected messages as your migration list:

1. Run your usual traffic and test suite on 1.13 with deprecations logged (the Symfony profiler, the `deprecation`
   log channel, or PHPUnit's deprecation report).
2. For each class listed, find the code that changes it without flushing: typically a listener of
   `ContactSubmissionCreatedEvent` or `ContactSubmissionsDeletedEvent`, a notifier or file uploader of yours, or code
   that calls `record()` in the middle of its own changes. Make it flush its own changes (or run it in your own
   transaction).
3. When no message is left, set `private_entity_manager: true`. The probe is silent in that mode.

The probe is read-only: it flushes, clears, closes or resets nothing. It is NowoTransactionDoctrineBundle's shared
`nowo_transaction_doctrine.host_flush_probe` when you register that bundle, otherwise one of the bundle's own; both are
reset at every request, message and command boundary (FrankenPHP worker mode with the kernel reset off included).

### Opting in: what changes

With `private_entity_manager: true`:

- The bundle's repositories, `nowo_contact_form.entity_manager` (which its controllers and services get) and
  `record()` use the private manager. It is created on the connection, configuration (mapping, metadata cache) and
  event manager (your Doctrine listeners) of `doctrine.entity_manager`, else of your default entity manager. The SQL
  filters enabled on that manager are mirrored.
- A bundle flush writes only the bundle's entities. A failed bundle write closes only the private manager, which is
  replaced on the next use; your manager stays open.
- Submission ids are still database identities, known after the bundle's flush; `record()` returns them as before.
- The private manager is dropped at every request, message and command boundary (and at `kernel.reset`): the bundle's
  entities never stay managed from one unit to the next. Changes the bundle left unflushed then are discarded and
  logged as a warning (classes and counts only).
- `getRepository(ContactForm::class)` on your own manager (or the `ContactFormRepository` service) returns the bundle's
  repository, which reads through the private manager: entities you load that way belong to the private manager. Do
  not `persist()` or `flush()` them through your manager; change them through the bundle's admin, or flush them
  through `nowo_contact_form.entity_manager`.
- The connection is shared: a transaction you open around `record()` includes the submission (the private flush then
  uses a savepoint), and your rollback undoes it. The created event and the notification still run right after the
  bundle's flush, before your commit (see USAGE, "Standard host and your own transaction").
- DBAL 3 with `use_savepoints` off: a failed private flush inside your transaction marks your transaction
  rollback-only. Turn savepoints on (always on in DBAL 4).
- An entity of yours with a to-one association to a bundle entity (for example `ContactForm`) must point at an object
  of the manager that flushes it: your manager's `getReference(ContactForm::class, $id)` (or an entity it loaded), never
  one returned by the bundle's repositories or services, which belong to the private manager.
- Listeners of `ContactSubmissionCreatedEvent` (and of `getSubmission()` on the notification) receive entities of the
  private manager: read them, but do not persist, remove or flush them through your manager.

### Preparing for 2.0

2.0 contains only the deprecations announced in 1.x:

- The private manager above is the only mode without `doctrine.entity_manager`: `doctrine.private_entity_manager` is
  removed (`true` is the behaviour, `false` is no longer possible). `doctrine.entity_manager` (a dedicated manager,
  the DDD option) stays. With both `private_entity_manager: false` and `entity_manager` set, remove
  `private_entity_manager`: the dedicated manager keeps working as today. If `entity_manager` names your default
  manager, 2.0 uses the private manager on it.
- `ContactFormFileUploadHandlerInterface` and its service alias, `ContactSubmissionNotification::getSubmission()` and
  the legacy admin layout bridge are removed (see [To 1.8.0](#to-180) and [To 1.6.0](#to-160)).

After 2.0.0 is tagged, the 1.x line gets security fixes for 6 months: Moderate and higher are backported to the last
1.x minor; Low ones are fixed in 2.x only, with the advice to upgrade.

## To 1.12.1

From **1.12.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.12.0

From **1.11.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

### Admin edits: row version (REQ-RUNTIME-003 rule 4)

From **1.11.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

**Schema change: add one column to two tables before you deploy** (the bundle ships no migrations; the mapped entities
select it, so every page that reads a form or a field fails until it exists). Generate the migration
(`php bin/console doctrine:migrations:diff`, with `--em=<name>` when you use `doctrine.entity_manager`) or run
`doctrine:schema:update --force` where you use that. On MySQL 8.4, MariaDB 11.4 and PostgreSQL 16 it is (table prefix
included if you set one):

```sql
ALTER TABLE nowo_contact_form ADD row_version INT DEFAULT 1 NOT NULL;
ALTER TABLE nowo_contact_form_field ADD row_version INT DEFAULT 1 NOT NULL;
```

Do not fill it: `1` is the correct value for every existing row. The migration is safe to run before the new code is
deployed (the old code ignores the column), so run it first on a rolling deploy. A host that maps the entities itself
with the shipped XML (`doctrine-xml/`) gets the same field there.

What changes:

- **A stale admin page is refused.** Two admins editing the same form or field used to overwrite each other (the later
  save wrote back every column its page showed). Now the form edit page carries the row version in a hidden field
  (`rowVersion`) and the field wizard keeps the version of its first page up to the last step (`flowBaseVersion`, hidden
  on the first step), and the save checks and advances it in the save's transaction. A page opened before another
  admin's save answers **409** with `X-Error-Code: CONTACT_FORM_STALE_VERSION`: the page is shown again with a "changed
  by someone else" message (a flash of type `error`; translation key `nowo_contact_form.admin.stale_version`), nothing is
  written, and the admin reloads and applies the change again. It is a domain answer, not `CONFLICT_001` /
  `CONFLICT_002`: there is no `Retry-After`. A stale field wizard starts again on the stored field.
- **Custom templates** that render the admin form fields one by one (`web_ui.templates.*`) must also render the hidden
  field: `{{ form_row(form.rowVersion) }}` (form edit) or `form_rest(form)`; the wizard's first step renders
  `flowBaseVersion` with its other fields. The shipped templates already do. Without the field every save is answered
  as stale (never a silent overwrite).
- Deleting a form or a field is not versioned (delete by id, idempotent). Creating needs no token.
- `ContactForm` and `ContactFormField` implement the new `VersionedRowInterface` (`getRowVersion()`, `setRowVersion()`);
  `ContactFormField` also has a transient `getFlowBaseVersion()` / `setFlowBaseVersion()` that is never persisted.
- New `ContactFormRepository::saveEdit()` and `ContactFormFieldRepository::saveEdit()` (the admin edit units).

## To 1.11.1

From **1.11.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

- **`nowo-tech/transaction-doctrine` ^1.7.1** is required (was ^1.6): `composer update nowo-tech/contact-form-bundle
  nowo-tech/transaction-doctrine`. No configuration change.
- **Commit tracking (`conflict_response.commit_tracking: bundle`) without `doctrine.entity_manager`:** if you map the
  bundle entities on a non-default manager, that manager's connection is now wrapped by the commit-tracking middleware
  too (next to the default manager's), so a commit there earlier in the request answers `CONFLICT_002`. Nothing to do;
  set `doctrine.entity_manager` to keep a single wrapped connection.
- **Your own `CommitLedger` service:** the bundle reuses transaction-doctrine's ledger only when its
  `nowo_transaction_doctrine.commit_tracking_middleware` is registered too (`commit_detection: true`). A
  `Nowo\TransactionDoctrine\WriteUnit\CommitLedger` service you registered yourself is no longer taken for it; the
  bundle keeps its own ledger and middleware. Nothing to do.

## To 1.11.0

From **1.10.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

Concurrency (REQ-RUNTIME-003, minor, no action required):

- **New dependencies**: `nowo-tech/transaction-contract` ^1.0 and `nowo-tech/transaction-doctrine` ^1.6 (installed by Composer). Registering transaction-doctrine's Symfony bundle is optional.
- **Lock conflicts answer 409 instead of 500** on the bundle's routes, with `X-Conflict-Code: CONFLICT_001` + `Retry-After`, or `CONFLICT_002` without `Retry-After` when part of the request was committed. To answer 503 instead (proxies or monitors that retry on 503):

  ```yaml
  nowo_contact_form:
      conflict_response:
          status: 503
          retry_after: 2
  ```

  Unset, the options follow `nowo_transaction_doctrine.conflict_response` when that bundle is registered. Your own routes are not affected. Cross-origin clients that read the code must have `X-Conflict-Code` in `Access-Control-Expose-Headers`.
- **Commit tracking (`conflict_response.commit_tracking`)**: with transaction-doctrine's bundle registered and `commit_detection` on, the bundle reuses its ledger and registers no middleware. Otherwise, by default (`bundle`), it adds transaction-doctrine's `CommitTrackingMiddleware` (`nowo_contact_form.commit_tracking_middleware`) to the connection of its own entity manager only; your other connections are not wrapped. `all` wraps every Doctrine connection (a commit of yours on another connection earlier in the request then makes a later conflict `CONFLICT_002`); `off` registers no middleware. On DBAL 3 the wrapped connection's `commit()` returns null instead of true (transaction-doctrine's wrapper); if your code checks that return value on the bundle's connection, set `commit_tracking: off` or register transaction-doctrine's bundle.
- **Duplicate keys on admin saves answer 409** with `X-Error-Code: CONTACT_FORM_DUPLICATE_KEY` (before: 500). Nothing changes on the public form.
- **`nowo:contact-form:cleanup-submissions` exits 1** with "A lock conflict … Run the command again" on a lock conflict (before: an uncaught exception, also exit 1). Schedulers that retry on a non-zero exit keep working.
- The bundle does not use transaction-doctrine's runner on your entity manager, so the runner's `LogicException` on unflushed host changes does not apply here.

See [CONCURRENCY](CONCURRENCY.md).

## To 1.10.0

From **1.9.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.9.0

From **1.8.x** (next minor, unreleased): no migration, no configuration change, nothing to do. The entities keep
their attribute mapping unless you opt in.

```bash
composer update nowo-tech/contact-form-bundle
```

- **XML mapping (opt-in, REQ-ARCH-001 rule 2).** Hosts whose entity managers load XML mapping only set
  `nowo_contact_form.doctrine.mapping_type: xml`: the bundle registers `src/Resources/config/doctrine-xml/*.orm.xml`
  on `doctrine.entity_manager` (or the default manager) instead of the attributes. Same tables, columns, indexes and
  constraints, so `doctrine:migrations:diff` finds nothing. Client ids stay as they are (integer `client_id`,
  string `client_reference`).
- **Deferred to 2.0** (needs a major, see [ARCHITECTURE.md](ARCHITECTURE.md#done-in-20)): without
  `doctrine.entity_manager`, the bundle keeps flushing the default entity manager (REQ-ARCH-001 rule 6). Set
  `doctrine.entity_manager` to a dedicated manager now if the bundle must never commit your pending changes; the
  deprecated `ContactFormFileUploadHandlerInterface` is removed in 2.0.

## To 1.8.2

From **1.8.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.8.1

From **1.8.0**: patch release, no migration, no configuration change.

```bash
composer require nowo-tech/contact-form-bundle:^1.8.1
```

`ContactFormEntityManagerClearSubscriber` (internal) now tracks each console run as a frame (Command + input) at
`console.command` / `console.error` / `console.terminate` priority `PHP_INT_MAX` and also listens to `console.error`
and Messenger `WorkerMessageSkipEvent`, so a host listener that throws or stops the propagation can no longer stop the
clears of the bundle's entity manager in a long-lived process (audits NM and NL2-v). Its public `on*()` methods now take
the event object; they are not a public API.

## To 1.8.0

From **1.7.x**: no migration, no configuration change. Every change is additive; deprecated APIs keep working until
2.0 (REQ-ARCH-001, framework-free ports).

```bash
composer require nowo-tech/contact-form-bundle:^1.8
```

**File upload service.** `ContactFormFileUploadHandlerInterface::upload(UploadedFile, ContactForm, ContactFormField)`
is deprecated (removed in 2.0). Implement `Nowo\ContactFormBundle\Upload\ContactFormFileUploaderInterface` instead:

```php
// Before (deprecated)
public function upload(UploadedFile $file, ContactForm $form, ContactFormField $field): string
{
    $name = bin2hex(random_bytes(16)) . '.' . $file->guessExtension();
    $file->move($this->dir . '/' . $form->getSlug(), $name);

    return $name;
}

// After (1.8)
public function store(UploadedContactFile $file, ContactFormFileTarget $target): string
{
    $name = bin2hex(random_bytes(16)) . '.bin';            // or map $file->getMimeType() to an extension
    $file->moveTo($this->dir . '/' . $target->formSlug, $name);

    return $name;
}
```

| Before (`UploadedFile` / entities) | After (`UploadedContactFile` / `ContactFormFileTarget`) |
|---|---|
| `getClientOriginalName()` | `getClientName()` (same value) |
| `getClientOriginalExtension()` | `getClientExtension()` |
| `getSize()` | `getSize()` (`null` instead of `false` when unknown) |
| `getMimeType()` (server-side guess) | `getMimeType()` (same value) |
| `getPathname()` / `fopen()` | `openStream()` (you close it) |
| `move($dir, $name)` | `moveTo($dir, $name)` (same move for a real upload; `ContactFormFileException` instead of `FileException`) |
| `$form->getId()` / `getSlug()` | `$target->formId` / `formSlug` |
| `$field->getId()` / `getName()` / `getOptions()` | `$target->fieldId` / `fieldName` / `fieldOptions`; `$target->locale` is new |

- `nowo_contact_form.file_upload.service` accepts either kind of service. The bundle uses the new port when your
  service implements it (also when it implements both), otherwise the old `upload()` (with a runtime deprecation).
- If you aliased `ContactFormFileUploadHandlerInterface` in your own services, alias (or decorate)
  `ContactFormFileUploaderInterface` instead. The deprecated alias now points at the bundle's null handler unless your
  service implements the old interface, so `lint:container` stays green.
- Validation is identical: on the public form the same size and MIME limits run before your service, which never
  sees a file the form rejected. (`ContactSubmissionRecorderInterface::record()` does not validate values as files,
  as before.)
- **Decorators: move them to the new port when you migrate.** A decorator of `ContactFormFileUploadHandlerInterface`
  (antivirus, quarantine…) keeps the deprecated port selected, also when your service implements both interfaces, so
  it keeps running; the bundle then calls `upload()`. Once you decorate `ContactFormFileUploaderInterface` instead,
  the new port is used. A decorator of the deprecated port is ignored only when the new port is decorated as well.
- The null handler's exception message now names `ContactFormFileUploaderInterface`.

**Notifiers.** `ContactSubmissionNotification::getSubmission()` (the entity) is deprecated (removed in 2.0). Use
`getSubmissionId()`, `getLocale()`, `getClientReference()`, `getClientLabel()`, `isAnonymous()`, `getCreatedAt()` and the
existing `getFormName()`, `getFormSlug()`, `getFieldValues()`, `getNotificationRecipient()`.

**Mailer notifier.** For a client without a label, the "Client:" line now shows the client reference (any id type)
instead of the integer `client_id` (empty for UUID / ULID clients).

**Retention cleanup.** `SubmissionRetentionCleanerInterface` (alias of `SubmissionRetentionCleanupService`) is the new
port; the cleanup command depends on it. Type-hint the interface in your code.

**Removed in 2.0:** `ContactFormFileUploadHandlerInterface` (and its alias), `NullContactFormFileUploadHandler::upload()`,
`ContactSubmissionNotification::getSubmission()`.

## To 1.7.1

From **1.7.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

No configuration change is needed. With `doctrine.entity_manager` set, the bundle now clears that manager at the
outermost request, Messenger and console boundaries, and unflushed changes on it are discarded there: flush bundle
entity changes inside the unit of work that makes them. Code that keeps a bundle entity (`ContactForm`,
`ContactSubmission`, ...) from one request, message or command to the next must load it again by id. Nothing is
cleared when `doctrine.entity_manager` names the host's default manager. Hosts that bypass the services resetter must still clear their own entity managers at those boundaries
(see [FRANKENPHP-WORKER-AUDIT.md](FRANKENPHP-WORKER-AUDIT.md#usage-recommendations-in-worker-mode)).

## To 1.7.0

From **1.6.4**:

```bash
composer update nowo-tech/contact-form-bundle
```

**Schema change**: a nullable `client_reference VARCHAR(64)` column on the submissions table. Generate the migration
(`php bin/console doctrine:migrations:diff`, with `--em=<name>` when you use `doctrine.entity_manager`) and backfill the
existing links once (table prefix included if you set one).

On **MySQL / MariaDB** the column must compare exactly (binary, no-pad collation; audit LI-CF-L2): the default
collations would let `tenanta` match `tenantA`, `TENANTA` and `tenanta `, and `tenant` match `téñant`. The bundle adds
the collation to the generated schema, so `doctrine:migrations:diff` produces it; if you write the migration by hand:

```sql
-- MySQL 8.0+
ALTER TABLE nowo_contact_submission ADD client_reference VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL;
-- MariaDB
ALTER TABLE nowo_contact_submission ADD client_reference VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_nopad_bin DEFAULT NULL;
-- MySQL 5.7 (binary, but PAD SPACE: trailing spaces still compare equal)
ALTER TABLE nowo_contact_submission ADD client_reference VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL;
-- PostgreSQL / SQLite (already exact)
ALTER TABLE nowo_contact_submission ADD client_reference VARCHAR(64) DEFAULT NULL;
```

Backfill:

```sql
-- PostgreSQL / SQLite
UPDATE nowo_contact_submission SET client_reference = CAST(client_id AS VARCHAR(64)) WHERE client_id IS NOT NULL AND client_reference IS NULL;
-- MySQL / MariaDB
UPDATE nowo_contact_submission SET client_reference = CAST(client_id AS CHAR(64)) WHERE client_id IS NOT NULL AND client_reference IS NULL;
```

Until the backfill runs, `getClientReference()` falls back to `client_id`, so reads are correct either way; SQL that
selects by `client_reference` needs the backfill.

- **Client ids of any type** (UUID, ULID, strings, integers beyond 32 bits) are stored in `client_reference`, exactly
  as the client id is given (no trimming, no case folding). Select, show, export and erase submissions by
  `client_reference` with an **exact** comparison: `WHERE client_reference = :id` with the id exactly as your client
  has it. Do not wrap the column in `LOWER()` / `TRIM()`, do not use `LIKE`, and on MySQL keep the binary collation
  above (or compare `BINARY client_reference = :id` if your column was created without it). `client_id`, `getClientId()` and `setClientId()` are
  deprecated (removed in 2.0); `setClientId()` also sets `client_reference`.
- **Optional `doctrine.entity_manager`**: maps the entities on that manager only and makes the bundle use it everywhere.
  Move the contact form tables to its connection (or point it at the same database).
- **Optional `client_reference_resolver`**: a service implementing `ClientReferenceResolverInterface` for the public
  form (DDD hosts without a client entity). Without it nothing changes.
- **Events**: `ContactSubmissionCreatedEvent` gained id / value getters; new `ContactSubmissionsDeletedEvent`.
- The retention cleanup no longer `clear()`s the entity manager. If your own code relied on that side effect when it
  ran the cleanup service in the same process, clear your own manager yourself.
- Code that replaced the admin controllers and relied on the autowired default `EntityManagerInterface` action argument
  now receives `nowo_contact_form.entity_manager` (the same object in a standard host).

## To 1.6.4

From **1.6.3**:

```bash
composer update nowo-tech/contact-form-bundle
```

Target **1.6.4**, from **1.6.3**:

```bash
composer update nowo-tech/contact-form-bundle
```

No schema change and no configuration change.

- **`client_label_property`** is read through a getter / isser / hasser or a public property. If your client entity
  exposed the label only through a private property, 1.6.3 failed every submission of an authenticated client; it now
  stores the client id (or `client`) as label. Add a getter (`getEmail()`) to keep a meaningful label.
- **Non-integer client ids** (UUID, ULID, strings) and integers outside the signed 32-bit range
  (-2147483648..2147483647, the width of the INTEGER column): `client_id` stays null and only `client_label`
  identifies the client, with a `warning` log entry per submission. Integer ids in that range are unaffected.
- **Do not select, show, export or erase submissions by `client_id`** when your client ids are non-integer (or
  bigint): new submissions have no `client_id`, so a "my submissions" page or a GDPR export / erasure by `client_id`
  misses them. Use `client_label` until `client_id` becomes a string column (next minor, below).
- `ContactSubmission::isAnonymous()` is now true only when both `client_id` and `client_label` are null:
  `!isAnonymous()` **no longer implies** `getClientId() !== null`.
- **Existing rows are not repaired by upgrading.** Rows written by 1.0.0–1.6.3 for non-integer client ids hold a
  truncated id (the leading digits of the id, `0`, or `1` for a `Uuid` object or any ULID) that is shared by
  unrelated clients: selecting by it returns, exports or erases other clients' submissions. Clear it:

  ```sql
  -- add your doctrine.table_prefix to the table name if you set one
  UPDATE nowo_contact_submission SET client_id = NULL WHERE created_at < '<date>';
  ```

  `<date>` is the upgrade to 1.6.4 when all your client ids have always been non-integer. If your client ids switched
  from integers to UUIDs / ULIDs at some point, also bound it to that switch (`AND created_at >= '<switch date>'`):
  the rows written before it hold real integer ids.

Planned for the next minor (not in 1.6.4): `client_id` becomes a `VARCHAR(64)` column storing `(string) getId()`
(existing integer values are kept as their string form) and `ContactSubmission::getClientId()` returns `?string`. It
needs a schema migration (`doctrine:schema:update` or a host migration) and is a BC break for code reading
`getClientId()` as `int`.

## To 1.6.3

From **1.6.2**:

```bash
composer update nowo-tech/contact-form-bundle
```

From **1.6.2**: no action if your `config/routes` imports `@NowoContactFormBundle/Resources/config/routes.yaml`. If the contact form pages appeared on Symfony >= 7.3 without that import (only through `controllers: { resource: routing.controllers }`), add the import now: the bundle routes are opt-in and no longer registered by `routing.controllers`.

## To 1.6.2

From **1.6.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.6.1

From **1.6.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.6.0

From **1.5.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

### Security hardening

- **Locale switch** stays `GET {prefix}/locale/{locale}`, but `redirect` (and the `Referer` fallback) must now be a
  path inside `web_ui.path_prefix`; anything else returns to the admin index. Links pointing outside the admin no
  longer bounce there.
- **CSRF required for the admin UI**: enable `framework.csrf_protection` and `framework.form.csrf_protection`
  (`symfony/security-csrf` is now a dependency), or set `web_ui.enabled: false`. The container refuses to compile
  otherwise.
- **`security.access_roles: []`** with the default checker and **`security.allow_unauthenticated: true` in `prod`** (or
  in any non-debug kernel whose environment does not start with `test`) now fail the compilation: configure a role (or a `security.access_checker`), keep the demo switch out of production.
- **`retentionDays`** must be between 0 and 3650 (`default_retention_days` 1 to 3650). Check existing forms: a negative
  value is now ignored by the cleanup (submissions kept) — set the intended number of days.
- **Length caps** on public values (`public_field_max_length.text: 255`, `.textarea: 10000`, phone 32): raise them in
  config if your forms collect longer answers. Admin name / slug are limited to 120 characters, the privacy URL to 500
  and `http(s)` only.
- **Field names** must match `^[a-z][a-z0-9_]*$` (not `gdpr_consent` / `_token`) when a field is saved through the
  wizard; rename legacy fields that do not. **File fields** need `file_upload.service`.
- **Rate limiting** counts every POST; optionally set `public_submission_rate_limit.limiter` to a
  `symfony/rate-limiter` factory.
- **Flex recipe**: `config/packages/security_nowo_contact_form.yaml` is no longer installed. If it is in your
  project, move its `access_control` line into `config/packages/security.yaml` and delete the file.

UiKit page contract (REQ-UI-003). No schema change. Hosts that relied on the bundle's own admin layout or on copies of
its admin templates must act; hosts that already pointed `web_ui.layout_template` at their layout keep working through a
deprecated bridge.

1. **Layouts once in UiKit.** Set `nowo_ui_kit.layouts.admin` (and `.guest`, used by the public contact form) to your
   layout or a one-file bridge (`{% use '@NowoUiKit/layout/_bridge.html.twig' %}`, see
   [CONFIGURATION](CONFIGURATION.md#admin-web-ui-layout-and-css)). Then remove `web_ui.layout_template` (default
   `null`). A 1.x layout still set there keeps rendering the pages inside its `content` block through
   `admin/_legacy_layout.html.twig` (deprecation; removed in 2.0). The value `@NowoContactFormBundle/admin/layout.html.twig`
   (the removed 1.x default) is mapped to `null`.
2. **CSS stack.** The bundle layout that loaded Bootstrap from a CDN is gone: your layout loads the CSS framework.
   Move `web_ui.css_framework` / `icon_set` to `nowo_ui_kit.css_framework` / `icon_set` (still copied there while
   UiKit has none; deprecated). Register a form theme (`twig.form_themes: ['bootstrap_5_layout.html.twig']`, …): the
   admin templates no longer force Bootstrap 5, and the seeded FormKit `contact_form` profile no longer adds
   `form-control` / `form-select` / `mb-2`.
3. **Route prefix.** Rename `admin_route_prefix` to `web_ui.path_prefix` (the old key still applies; deprecated). The
   container parameter `nowo_contact_form.admin_route_prefix` keeps the resolved value.
4. **Template overrides.** Copies of `admin/layout.html.twig`, `admin/base.html.twig`, `admin/_pagination.html.twig`,
   `admin/_locale_switch.html.twig` are dead: delete them. Overrides of the page templates were written for the 1.x
   variables: delete them and re-apply only what you need with `web_ui.templates.<page>` and a thin
   `{% extends '@!NowoContactFormBundle/...' %}` overriding one data block, or with the UiKit theme
   (`nowo_ui_kit.theme`, `theme.bundles.NowoContactFormBundle`). See [TEMPLATES](TEMPLATES.md).
5. **Public form.** `public/contact_form.html.twig` now extends the UiKit guest layout (`web_ui.public_layout_template`,
   null = `nowo_ui_kit.layouts.guest`) instead of printing a bare HTML document; flashes come from the layout. An app
   override of this template keeps working but freezes it (REQ-TWIG-001).
6. **Interface language.** The admin no longer renders its own locale switch: link
   `path('nowo_contact_form_admin_switch_locale', {locale: …})` from your layout's switcher.
7. **Deletes.** Contact forms, fields and submissions are deleted through the UiKit confirm dialog; the inline
   `data-confirm` script is gone. Hosts with their own CSP keep working (no inline handler).

### Template contract

| Page (`web_ui.templates` id) | Template | Scaffold | View model (`page`) | Data blocks |
| --- | --- | --- | --- | --- |
| `form_index` | `admin/form/index.html.twig` | `page/list` | `ListPage` | `nowo_ui_list_row` |
| `form_form` | `admin/form/form.html.twig` | `page/form` | `FormPage` | `nowo_ui_form_body` |
| `field_index` | `admin/field/index.html.twig` | `page/list` | `ListPage` | `nowo_ui_list_row` |
| `field_form` | `admin/field/form.html.twig` | `page/wizard` | `WizardPage` | `nowo_ui_wizard_step` |
| `submission_index` | `admin/submission/index.html.twig` | `page/list` | `ListPage` | `nowo_ui_list_row` |
| `submission_show` | `admin/submission/show.html.twig` | `page/show` | `ShowPage` | — |
| `public_form` | `public/contact_form.html.twig` | guest layout (unique page) | `header` (`PageHeader`), `page_layout` | `nowo_ui_page_header`, `nowo_ui_content` |

| Removed / deprecated | Replacement |
| --- | --- |
| `admin/layout.html.twig`, `admin/base.html.twig` | `nowo_ui_kit.layouts.admin` (UiKit layouts) |
| `admin/_pagination.html.twig` | UiKit `pagination` partial (scaffold) |
| `admin/_locale_switch.html.twig` | host locale switcher → `nowo_contact_form_admin_switch_locale` |
| `data-confirm` + `window.confirm()` | UiKit confirm `<dialog>` (`Action::delete` + `Confirm`) |
| globals `nowo_contact_form_layout_template` / `_css_framework` / `_icon_set` (deprecated) | `nowo_ui_layout`, `nowo_ui_kit.*` |
| 1.x page variables (`forms`, `fields`, `submissions`, `pages`, `total`, `pageSize`, `flow`, `deleteForm`, int `page`) | the `page` view model |

## To 1.5.1

From **1.5.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.5.0

From **1.4.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

- Controllers (`ContactForm*Controller`, `ContactSubmissionAdminController`), form types under `Nowo\ContactFormBundle\Form\` and `DependencyInjection\Configuration` are now `@final`: Symfony's debug class loader reports a deprecation if your application extends them. They become `final` in 2.0, so move to decoration (`#[AsDecorator]`) or replace the service/route.
- If you override `admin/submission/show.html.twig`, the delete button now uses the `deleteForm` form view (`form_start(deleteForm)` … `form_end(deleteForm)`).

## To 1.4.1

From **1.4.0**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.4.0

From **1.3.2**:

```bash
composer update nowo-tech/contact-form-bundle
```

From **1.3.2**:

```bash
composer update nowo-tech/contact-form-bundle nowo-tech/form-kit-bundle nowo-tech/ui-kit-bundle -W
```

Requires **FormKit ^2.13** and **UiKit ^2.5.1** (UiKit 1.x dropped).

What hosts may notice:

- **Bootstrap JS removed:** the bundle layout no longer loads `bootstrap.bundle.min.js` from the CDN. If your own
  admin pages relied on it being there (dropdowns, collapses, modals), load it from your layout. The Bootstrap CSS link
  is unchanged.
- **Translation tabs:** `admin/form/_translation_tabs.html.twig` and `admin/field/_translation_tabs.html.twig` keep
  their paths and the `form` variable but render FormKit / UiKit locale tabs. Overrides that copy the Bootstrap markup
  must be re-copied (see [TEMPLATES](TEMPLATES.md)). The tabs need UiKit's `nowo-ui-tabs.js` (loaded by
  `admin/base.html.twig`); a custom `nowo_ui_scripts` block must include `{{ include(nowo_ui_partial('scripts')) }}`.
- **Changed DOM ids / classes:** `#form-translation-tabs` / `#form-translation-tab-<locale>` /
  `#form-translation-pane-<locale>` → root `#form-translation`, buttons `#tab-form-translation-<locale>`, panels
  `#tab-form-translation-<locale>-panel` (field wizard: `field-translation`). `data-bs-toggle="tab"`, `.tab-pane`,
  `.tab-content` are gone.
- **Order:** the default locale comes first (was alphabetical).
- **Locale menu:** with 3+ admin locales the switcher is a `<details>` element (`#admin-locale-dropdown` is its
  `<summary>`), not a Bootstrap dropdown.

## To 1.3.2

From **1.3.1**:

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.3.1

From **1.3.0** — SECURITY.md covers upload limits, default rate limit and rich-text sanitizing.

```bash
composer update nowo-tech/contact-form-bundle
```

- No breaking changes. No application upgrade steps.

## To 1.3.0

From **1.2.0** — security - file upload size/type limits by default, access checker wired with an optional authorization checker.

```bash
composer update nowo-tech/contact-form-bundle
```

- **Behaviour change (file fields):** uploads are now validated with a `File` constraint — max `5M` and a MIME allow-list (PDF, text, Word/ODT, JPEG/PNG/GIF/WebP) by default. Forms accepting other types (e.g. ZIP, spreadsheets) or larger files must set `nowo_contact_form.file_upload.max_size` / `mime_types` (`null` / `[]` restore the previous unlimited behaviour) or override per field via `options.max_size` / `options.mime_types`.
- With `security.allow_unauthenticated: true` **and** SecurityBundle installed, `ContactFormAccessCheckerInterface` is now the role-based checker (it was allow-all). The bundle's admin subscriber still skips the check in that mode; only host code injecting the interface is affected.

## To 1.2.0

From **1.1.3** — security: admin access enforced, cross-bundle services wired, nested rich-text sanitized.

```bash
composer update nowo-tech/contact-form-bundle
```

- **Behaviour change:** admin CRUD routes now enforce `security.access_roles` (default `ROLE_ADMIN`) or the custom `access_checker`; before, only the host firewall protected them. Users without the role now get 403.
- Admin routes return 404 when `web_ui.enabled: false`.
- The public submission rate limit (enabled by default) now really applies via `cache.app`; excess requests get 429. Mailer notifications are sent when `notifications.mailer.enabled` is set. The bundle no longer overrides the app's `clock` service.

## To 1.1.3

From **1.1.2** — dependency refresh and repository maintenance.

```bash
composer update nowo-tech/contact-form-bundle
```

- No breaking changes. No application upgrade steps.

## To 1.1.2

No action required unless you override admin templates (see [Security — CSP](SECURITY.md#content-security-policy-csp)):

- **`admin/base.html.twig`** (or its `nowo_ui_scripts` block): if you overrode it only to add the nonce, delete the override. Otherwise copy the new delegated `submit` listener (forms with `data-confirm`), or the submission delete confirmation stops prompting.
- **`admin/submission/show.html.twig`**: replace `onsubmit="return confirm(…)"` with `data-confirm="…"`.

## To 1.1.1

From **1.1.0** — dependency refresh and a PHPStan-only fix. No breaking changes. No application upgrade steps.

```bash
composer update nowo-tech/contact-form-bundle
```

## To 1.1.0

From **1.0.23** — consent sanitize + `access_roles` fail-closed; Doctrine `SortDirection`.

```bash
composer update nowo-tech/contact-form-bundle
php bin/console cache:clear
```

- Empty `security.access_roles` denies admin routes. Set roles / custom checker, or demo-only `allow_unauthenticated`.
- Consent HTML is sanitized on persist — review custom admin templates if you relied on raw HTML.
- Ensure `doctrine/orm` is `^3.7` (SortDirection).

## To 1.0.23

From **1.0.22** — REQ-CS-008 Igor FrankenPHP worker audit (igor-php require-dev, igor.json, make igor).

```bash
composer update nowo-tech/contact-form-bundle
php bin/console cache:clear
```

- No application upgrade steps for require-dev Igor tooling (REQ-CS-008). Consumers do not pull `igor-php/igor-php` transitively.

## From 1.0.21 to 1.0.22

No configuration changes. Behaviour changes relevant to worker runtimes (FrankenPHP, kernel not reset between requests):

- `ContactSubmissionProcessor::process()` returns a **detached** `ContactSubmission` (id set, values loaded). `ContactSubmissionCreatedEvent` listeners still receive the managed entity. Code that modified the returned submission and relied on a later `flush()` must re-fetch it first.
- `ContactFormRepository::findOneEnabledBySlug()` and `ContactFormFieldRepository::findByFormOrdered()` refresh already managed entities from the database. Do not call them between changing a form/field and flushing it in the same request.
- `ContactSubmissionProcessor` has a new optional trailing constructor argument (`$entityManagerResolver`); manual construction keeps working. Autowired installs receive it from the extension.
- All bundle repositories now extend `WorkerSafeServiceEntityRepository` (same public API). See [FRANKENPHP-WORKER-AUDIT.md](FRANKENPHP-WORKER-AUDIT.md).

## From 1.0.20 to 1.0.21

No application upgrade steps. Demo MySQL env policy and PSR docs only.

## 1.0.20 (2026-08-20)

### Public dynamic forms use FormKit `contact_form` profile

`DynamicContactFormBuilder` merges field options through `FormOptionsMerger` with profile
`contact_form` and form name `public_contact`. Hosts can set spacing / chrome in YAML:

```yaml
# config/packages/nowo_form_kit.yaml
nowo_form_kit:
    profiles:
        contact_form:
            defaults:
                row_attr:
                    class: mb-5
```

CMS labels / help / placeholders are unchanged (`translation_domain: false`; conventions off). Prefer **`^1.0.20`**.

```bash
composer update nowo-tech/contact-form-bundle
```

## 1.0.19 (2026-08-20)

Review Flex `when@prod` rate limits and `security_nowo_contact_form.yaml` after update. Prefer **`^1.0.19`**.

```bash
composer update nowo-tech/contact-form-bundle
```

## 1.0.18 (2026-08-19)

No application upgrade steps.

```bash
composer update nowo-tech/contact-form-bundle
```

## 1.0.17 (2026-08-19)

Prefer this over 1.0.16 if the host pins `doctrine/orm` 3.6.8. No config changes; `doctrine.table_prefix` from 1.0.16 remains.

## 1.0.16 (2026-08-19)

Optional Doctrine table prefix. Backward compatible when left empty.

```yaml
nowo_contact_form:
    doctrine:
        table_prefix: ''   # default — keep nowo_contact_form, nowo_contact_submission, …
        # table_prefix: 'app_'  # → app_nowo_contact_form, …
```

If you set a non-empty prefix on an existing database, rename tables (or migrate) to match before deploying.

**Note:** 1.0.16 temporarily required `doctrine/orm <3.6.8`. Use **1.0.17+** with ORM 3.6.8.

## 1.0.15 (Symfony 8 demos / Hot Reload 1.4)

- **No application upgrade steps.** No application upgrade steps. **Demos only:** Hot Reload Bundle `^1.4` (FrankenPHP Mercure/`hot_reload`, `dev`/`test`).

## 1.0.14 (2026-08-04)

Notable dependency and admin UI stack updates. No schema changes.

### UiKitBundle (admin UI)

Admin UI now depends on **[UiKitBundle](https://github.com/nowo-tech/UiKitBundle)** (`nowo-tech/ui-kit-bundle` `^1.4`).

1. Require the package (pulled transitively once you update this bundle) and run `assets:install`.
2. Stylesheet package: `asset('css/nowo-ui.css', 'nowo_ui_kit')` via `admin/base.html.twig`.
3. Optional: set `nowo_ui_kit.css_framework` / `icon_set` in the host. If unset, ContactForm seeds those keys from `web_ui.css_framework` / `icon_set`.
4. Template overrides: extend `@NowoContactFormBundle/admin/base.html.twig` and use UiKit macros (`ui.flash`, `ui.btn`) instead of hard-coded Bootstrap alert/button classes where applicable.

### FormKitBundle (admin forms)

Ensure `nowo-tech/form-kit-bundle` ^2.0 is installed (pulled transitively) and `Nowo\FormKitBundle\NowoFormKitBundle` is registered. Form types use profile `contact_form` via `#[FormKitConfig]`; the bundle prepends that profile when the host has not defined it. Optional host YAML: `config/packages/nowo_form_kit.yaml`.

### Twig Extra Bundle (REQ-TWIG-004)

Hosts that render this bundle's Twig templates must install:

```bash
composer require twig/extra-bundle twig/string-extra
```

and enable `Twig\Extra\TwigExtraBundle\TwigExtraBundle`. Flex recipes usually register it automatically (also pulled as a direct dependency of this package).

### Clock

`symfony/clock` is now a direct dependency for the `NativeClock` fallback when the host has no `clock` service. No action if FrameworkBundle already provides `clock`.

### Twig-CS-Fixer (maintainers)

Package maintainers: `composer twig:lint` / `composer twig:fix` use `.twig-cs-fixer.php` over `src/` (and `templates/` when present).

## 1.0.13 (2026-07-30)

No schema changes. Backward compatible for typical `web_ui.layout_template` installs.

- **Application installs**: Prefer this release if you embed admin UI in a host layout. Bundle admin pages now extend `@NowoContactFormBundle/admin/base.html.twig`, which extends your `web_ui.layout_template` and calls `{{ parent() }}` for styles/scripts. Keep the host (or bridge) layout as a full HTML document without `parent()` in those blocks.
- **Template overrides**: If you override individual admin page templates, extend `@NowoContactFormBundle/admin/base.html.twig` (or an equivalent shell) instead of the layout global alone.
- **Otherwise**: Config keys and defaults are unchanged.

## 1.0.12 (2026-07-29)

No breaking changes for application installs.

- **Application installs**: No action required. Package API and configuration are unchanged.
- **Contributors / demo**: Makefiles detect Compose V2 first and fall back to V1. Soft `-include` of monorepo `update-deps` helpers means `make` works in a standalone clone without `bundles/.scripts/`. Prefer `docker compose` if both CLIs are available.

## 1.0.11 (2026-07-28)

No schema changes. Backward compatible for typical DI installs.

- **Application installs**: Prefer pulling this release so admin/time-sensitive services receive `Psr\Clock\ClockInterface` (usually auto-wired as `symfony/clock`). If you instantiate `ContactSubmissionProcessor`, `ContactFormSubmissionRateLimiter`, or `SubmissionRetentionCleanupService` manually, pass a clock implementation.
- **Contributors**: PHPUnit / CI fail on direct Symfony deprecations (`SYMFONY_DEPRECATIONS_HELPER=max[direct]=0`). Coverage exclusions are documented in [COVERAGE.md](COVERAGE.md).

## 1.0.10 (2026-07-27)

No breaking changes for application installs.

- **Application installs**: No action required. Package API and configuration are unchanged.
- **Contributors / maintainers**: `make release-check` now runs `check-open-prs` (REQ-REL-003). Resolve or hold open GitHub PRs before tagging. See [RELEASE.md](RELEASE.md).

## 1.0.9 (2026-07-27)

Additive configuration for admin Web UI security and layout (backward compatible defaults).

- **New config**: `web_ui.*` (`layout_template`, `css_framework`, `icon_set`, `list_page_size`) and `security.*` (`access_roles`, `access_checker`, `allow_unauthenticated`).
- **Admin access**: By default admin routes require `ROLE_ADMIN` via `ContactFormAccessCheckerInterface`. Hosts without `symfony/security-bundle` must set `security.allow_unauthenticated: true` (demo/dev only) or install SecurityBundle. Production hosts should keep `allow_unauthenticated: false` and add `access_control` for `admin_route_prefix`.
- **Admin lists**: Forms and submissions indexes are paginated (`web_ui.list_page_size`, default `20`).
- **Twig**: Admin pages extend `nowo_contact_form_layout_template`. Override `web_ui.layout_template` to use your app layout (or a one-file bridge).
- **Admin index URL**: Canonical path is `/admin/contact-forms/` (trailing slash). Requests without the slash may 301 to the slash form.
- **Flex recipe**: Documented under `.symfony/recipe`; see [INSTALLATION.md](INSTALLATION.md).
- **Otherwise**: No schema changes; existing form/field/submission data is unchanged.

## 1.0.8 (2026-07-24)

No breaking changes for application installs.

- **Application installs**: No action required. Package API and configuration are unchanged.
- **Contributors / CI**: PHPStan now loads FrankenPHP classic + worker rulesets (`nowo-tech/phpstan-frankenphp`). Run `composer update nowo-tech/phpstan-frankenphp` (or full `composer update`) in the bundle repo if you develop against this release.
- **Demo contributors**: Symfony 8 demo image is PHP **8.5** (`dunglas/frankenphp:1-php8.5-alpine`). Rebuild the demo image after pull (`make -C demo/symfony8 build` then `make up`). `FRANKENPHP_MODE` defaults remain as in 1.0.7.

## 1.0.7 (2026-07-22)

No breaking changes for application installs.

- **Application installs**: No action required. Changes are limited to the FrankenPHP demo and docs.
- **Demo contributors**: The demo defaults to `FRANKENPHP_MODE=worker`. Set `classic` in `demo/symfony8/.env` for per-request PHP / easier hot-reload, then recreate the container (`docker compose up -d` or `make up`). See [DEMO-FRANKENPHP.md](DEMO-FRANKENPHP.md).

## 1.0.6 (2026-07-22)

Notable for apps that reference bundle Twig templates by logical name.

- **Twig namespace** — Prefer `@NowoContactFormBundle/...` (public form and admin already use this). If you still call `@NowoContactForm/...`, switch to `@NowoContactFormBundle/...`.
- **Application overrides** — Keep overrides under `templates/bundles/NowoContactFormBundle/...`; `TwigPathsPass` now prepends that path so they take precedence for the `NowoContactFormBundle` Twig namespace.
- **Otherwise**: No schema or configuration changes.

## 1.0.5 (2026-07-20)

No breaking changes for application installs.

- **Application installs**: No action required. Fix is limited to the bundle’s integration test kernel.
- **Host apps on doctrine-bundle 3.x**: If you still set `auto_generate_proxy_classes` / `enable_lazy_ghost_objects`, remove them (they were removed in doctrine-bundle 3.0).

## 1.0.4 (2026-07-20)

No breaking changes for application installs.

- **Symfony 8 host apps**: Prefer `doctrine/doctrine-bundle` `^3.1` (2.x does not support Symfony 8). The bundle constraint remains `^2.13 || ^3.0` for Symfony 7.4.
- **Demos**: `demo/symfony7` was removed; use `demo/symfony8` only (`http://localhost:8021`).
- **Demo migrations**: If `make -C demo/symfony8 up` previously failed with duplicate `select_options`, pull 1.0.4 (or delete `demo/symfony8/var/data.db`) and run `up` again.
- **Contributors**: Root and demo Makefiles use `docker compose` (Compose V2 plugin) instead of standalone `docker-compose`.

## 1.0.3 (2026-07-20)

No breaking changes.

- **Application installs**: No action required. Changes are tests, documentation, and contributor/CI git hygiene (REQ-GIT-001).
- **Contributors**: Run `make setup-hooks` once per clone. Do not add Cursor co-author trailers to commits. See [GITHUB_CI.md](GITHUB_CI.md) and [Contributing](CONTRIBUTING.md).

## 1.0.2 (2026-07-13)

No breaking changes.

- **Integrators**: No action required. CI/test dependency (`symfony/var-exporter`) and documentation only.

## 1.0.1 (2026-07-13)

No breaking changes.

- **CSRF on public forms**: The bundle no longer sets `csrf_protection` / `csrf_field_name` on every dynamic form. Enable CSRF in your Symfony app (`framework.form.csrf_protection.enabled: true` and `symfony/security-csrf` installed). See [Security](SECURITY.md).

## 1.0.0 (2026-07-13)

First stable release. No upgrade steps when installing for the first time.

- **PHP**: 8.2 or higher (below 8.6).
- **Symfony**: 7.4 or 8.0+ (admin field wizard requires Symfony Form **8.1+**).
- **Doctrine ORM**: 2.17+ or 3.x with `doctrine/doctrine-bundle` ^2.13 or ^3.0.

### Fresh install checklist

1. `composer require nowo-tech/contact-form-bundle`
2. Register `Nowo\ContactFormBundle\NowoContactFormBundle` and import bundle routes (see [Installation](INSTALLATION.md)).
3. Apply schema (`doctrine:schema:update` or application migration; reference SQL in `demo/symfony8/migrations/`).
4. Copy `config/packages/nowo_contact_form.yaml` defaults from the vendor package or Flex recipe.
5. Secure admin routes in your application firewall (see [Usage](USAGE.md)).
6. Schedule `nowo:contact-form:cleanup-submissions` in production for GDPR retention.

### Optional integrations

- **symfony/mailer** — email notifications (`notifications.mailer.enabled`).
- **nowo-tech/phone-input-bundle** — rich phone fields with country selector.
- **symfony/security-bundle** — automatic client linking for authenticated users.
