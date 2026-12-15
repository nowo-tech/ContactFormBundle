# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

## Table of contents

- [[Unreleased]](#unreleased)
- [[2.1.1] - 2026-12-15](#211---2026-12-15)
- [[2.1.0] - 2026-12-14](#210---2026-12-14)
- [[2.0.3] - 2026-12-13](#203---2026-12-13)
- [[2.0.2] - 2026-11-22](#202---2026-11-22)
- [[2.0.1] - 2026-11-21](#201---2026-11-21)
- [[2.0.0] - 2026-11-21](#200---2026-11-21)
- [[1.13.1] - 2026-11-20](#1131---2026-11-20)
- [[1.13.0] - 2026-11-20](#1130---2026-11-20)
- [[1.12.1] - 2026-11-20](#1121---2026-11-20)
- [[1.12.0] - 2026-11-20](#1120---2026-11-20)
- [[1.11.1] - 2026-11-19](#1111---2026-11-19)
- [[1.11.0] - 2026-11-19](#1110---2026-11-19)
- [[1.10.0] - 2026-11-13](#1100---2026-11-13)
- [[1.9.0] - 2026-11-13](#190---2026-11-13)
- [[1.8.2] - 2026-11-13](#182---2026-11-13)
- [[1.8.1] - 2026-11-12](#181---2026-11-12)
- [[1.8.0] - 2026-11-12](#180---2026-11-12)
- [[1.7.1] - 2026-11-12](#171---2026-11-12)
- [[1.7.0] - 2026-11-11](#170---2026-11-11)
- [[1.6.4] - 2026-11-10](#164---2026-11-10)
- [[1.6.3] - 2026-10-30](#163---2026-10-30)
- [[1.6.2] - 2026-10-30](#162---2026-10-30)
- [[1.6.1] - 2026-10-28](#161---2026-10-28)
- [[1.6.0] - 2026-10-27](#160---2026-10-27)
- [[1.5.1] - 2026-10-24](#151---2026-10-24)
- [[1.5.0] - 2026-10-21](#150---2026-10-21)
- [[1.4.1] - 2026-10-20](#141---2026-10-20)
- [[1.4.0] - 2026-10-19](#140---2026-10-19)
- [[1.3.2] - 2026-10-18](#132---2026-10-18)
- [[1.3.1] - 2026-10-13](#131---2026-10-13)
- [[1.3.0] - 2026-10-13](#130---2026-10-13)
- [[1.2.0] - 2026-10-13](#120---2026-10-13)
- [[1.1.3] - 2026-10-13](#113---2026-10-13)
- [[1.1.2] - 2026-10-09](#112---2026-10-09)
- [[1.1.1] - 2026-10-09](#111---2026-10-09)
- [[1.1.0] - 2026-09-28](#110---2026-09-28)
- [[1.0.23] - 2026-09-27](#1023---2026-09-27)
- [[1.0.22] - 2026-09-24](#1022---2026-09-24)
- [[1.0.21] - 2026-08-24](#1021---2026-08-24)
- [[1.0.20] - 2026-08-20](#1020---2026-08-20)
- [[1.0.19] - 2026-08-20](#1019---2026-08-20)
- [[1.0.18] - 2026-08-19](#1018---2026-08-19)
- [[1.0.17] - 2026-08-19](#1017---2026-08-19)
- [[1.0.16] - 2026-08-19](#1016---2026-08-19)
- [[1.0.15] - 2026-08-18](#1015---2026-08-18)
- [[1.0.14] - 2026-08-04](#1014---2026-08-04)
- [[1.0.13] - 2026-07-30](#1013---2026-07-30)
- [[1.0.12] - 2026-07-29](#1012---2026-07-29)
- [[1.0.11] - 2026-07-28](#1011---2026-07-28)
- [[1.0.10] - 2026-07-27](#1010---2026-07-27)
- [[1.0.9] - 2026-07-27](#109---2026-07-27)
- [[1.0.8] - 2026-07-24](#108---2026-07-24)
- [[1.0.7] - 2026-07-22](#107---2026-07-22)
- [[1.0.6] - 2026-07-22](#106---2026-07-22)
- [[1.0.5] - 2026-07-20](#105---2026-07-20)
- [[1.0.4] - 2026-07-20](#104---2026-07-20)
- [[1.0.3] - 2026-07-20](#103---2026-07-20)
- [[1.0.2] - 2026-07-13](#102---2026-07-13)
- [[1.0.1] - 2026-07-13](#101---2026-07-13)
- [[1.0.0] - 2026-07-13](#100---2026-07-13)

## [Unreleased]

## [2.1.1] - 2026-12-15

### Fixed

- `ContactFormConsentRoutesCacheWarmer` now also fails `cache:warmup` (same `ContactFormConsentConfigurationException`
  as for an unknown route) when a consent route has a mandatory parameter other than the locale, for example
  `/{_locale}/legal/{slug}`; before, it passed warmup and answered 500 when the consent was rendered (ZJX-L1).

## [2.1.0] - 2026-12-14

### Added

- **Consent legal links per locale (CF-LEGAL, requested by podologiapriego-web).** All opt-in; without the new options
  and with the new columns empty, the public consent renders byte-for-byte what 2.0.3 rendered (checked by a test against
  the 2.0.3 template).
  - `nowo_contact_form.consent.privacy_route`, `terms_route`, `route_locale_parameter` (default `_locale`): the privacy
    policy and terms of use links generated for the request locale. Precedence: route > `ContactFormTranslation` URL >
    `ContactForm::privacyPolicyUrl` (privacy); route > translation URL (terms). An unknown route, or one needing other
    parameters, throws `ContactFormConsentConfigurationException`; the new optional cache warmer
    `ContactFormConsentRoutesCacheWarmer` fails `cache:warmup` first, also for a route without the locale parameter. A
    locale the route's requirements refuse falls back to the stored URLs. A generated URL must be http(s) or a
    same-origin path (a `javascript:` URL throws).
  - `ContactFormTranslation::privacyPolicyUrl` and `termsUrl` (nullable, http(s) only, max 500): per-locale URLs, in the
    admin translation tabs. **Schema change**: two nullable columns on `nowo_contact_form_translation` (UPGRADING "To
    2.1.0"; demo migration `Version20261214000000`), also in the XML mapping.
  - `consent.label_key` / `consent.label_domain` (default `messages`): one consent sentence with `%privacy_url%` and
    `%terms_url%`. The translated text is escaped first; only kit-built `<a href target="_blank" rel="noopener">` links
    (attribute-escaped URL, escaped text) replace the placeholders, in one pass. Replaces the per-translation consent
    label and the separate privacy link.
  - Twig function `nowo_contact_form_privacy_link(contactForm, translation, locale = null)`, used by
    `public/_form_fields.html.twig` for the separate privacy link.
  - Translations (7 locales): `nowo_contact_form.public.privacy_link_text`, `terms_link_text`, and the admin labels
    and help of the two URL fields.

## [2.0.3] - 2026-12-13

### Changed

- Dependency updates (2026-12) and the code/test fixes the new tool versions require; no runtime change.
- Dev tooling: phpstan 2.4, phpstan-phpunit/symfony, extension-installer, rector 2.9.x.
- Symfony 8.2: `ContactSubmissionProcessor` type-hints `Symfony\Contracts\EventDispatcher\EventDispatcherInterface` (the `Symfony\Component\...` alias is deprecated in 8.2; the component interface extends the contract, so every caller keeps working).
- PHP 8.6 and Symfony 8.2 support in CI (both stable, no allowed failures): `composer.json` allows PHP below 8.7 (was below 8.6) and `.github/workflows/forward-compat.yml` runs PHP 8.6 / Symfony 8.1 and PHP 8.5 / Symfony 8.2 cells.
- Demo: Symfony 8.2.

## [2.0.2] - 2026-11-22

### Fixed

- The public contact form showed the raw key `nowo_contact_form.public.phone_number_invalid` when a visitor typed an invalid phone number: Symfony translates constraint messages in the `validators` domain, and the text only existed in `NowoContactFormBundle.<locale>.yaml`. It now ships in `validators.<locale>.yaml` for every locale (de, en, es, fr, it, nl, pt) and is removed from the bundle domain, where nothing read it.

### Tests

- Regression test: every dotted constraint message used in `src/` exists in the `validators` catalogue of every shipped locale, and an invalid phone number renders translated text in each locale.

## [2.0.1] - 2026-11-21

### Fixed

- The build now also fails when a class that still implements the removed `ContactFormFileUploadHandlerInterface` is
  re-declared explicitly (YAML) as a decorator of `ContactFormFileUploaderInterface` or as the target of its alias;
  before, the explicit declaration hid the loading error and only the first upload failed.
- The `private_entity_manager` deprecation notice and the UPGRADING table no longer tell hosts with a dedicated
  `doctrine.entity_manager` to simply remove the key: with it, `true` still selects the private manager, and removing
  it switches that manager to direct flushing.
- `docs/ARCHITECTURE.md` no longer lists the removed upload handler SPI.

## [2.0.0] - 2026-11-21

2.0.0: a major release that removes only what 1.x deprecated (REQ-ARCH-001, REQ-BC-001). Read UPGRADING "To 2.0.0"
before upgrading: run the `client_id` backfill **before** the schema migration.

### Removed

- **BREAKING:** the 1.x host mode, in which contact form writes flushed the application's entity manager (deprecated
  since 1.13): the private entity manager is the only mode without `doctrine.entity_manager`. Removed with it: the two
  1.13 notices, the host-flush probe and `Doctrine\ContactFormHostFlushReporter` (internal). The trailing
  `$hostFlushReporter` constructor argument of `ContactSubmissionProcessor`, `SubmissionRetentionCleanupService` and
  the three admin controllers stays as an ignored `?object` (deprecated, removed in 3.0).
- **BREAKING:** `doctrine.private_entity_manager: false` fails the container build (the key is deprecated: `true` is a
  no-op, removed in 3.0).
- **BREAKING:** `Service\ContactFormFileUploadHandlerInterface`, its service alias and
  `NullContactFormFileUploadHandler::upload()` (deprecated since 1.8). `Upload\ContactFormFileUploaderInterface` is the
  only upload port. A configured `file_upload.service` that does not implement it, and any host service still tied to
  the removed interface (a class implementing it, an `#[AsAlias]` or alias of its id, an `#[AsDecorator]` of it, also
  with `onInvalid: IGNORE`), fail the container build with a message naming the service and the replacement.
- **BREAKING:** `ContactSubmissionNotification::getSubmission()` (deprecated since 1.8); the id and scalar accessors stay.
- **BREAKING:** the legacy admin layout bridge (`admin/_legacy_layout.html.twig`, `ContactFormPages::LEGACY_ADMIN_BRIDGE`,
  deprecated since 1.6): a `web_ui.layout_template` that does not render the UiKit canonical blocks fails with a
  `LogicException` naming the layout and what to do.
- **BREAKING:** the `admin_route_prefix`, `web_ui.css_framework` and `web_ui.icon_set` keys (deprecated since 1.6; a
  leftover key fails the build with what to set instead) and the Twig globals `nowo_contact_form_layout_template`,
  `nowo_contact_form_css_framework`, `nowo_contact_form_icon_set` (deprecated since 1.6) with the
  `ContactFormAdminTwigExtension::GLOBAL_*` constants. The container parameter `nowo_contact_form.admin_route_prefix`
  stays (same value as `web_ui.path_prefix`).
- **BREAKING:** the INTEGER `client_id` column, `ContactSubmission::getClientId()` / `setClientId()` (deprecated since
  1.7) and the `client_id` fallback of `getClientReference()`. A submission whose client is only in `client_id` loses its
  client link when the column is dropped: run the backfill first (new command
  `nowo:contact-form:backfill-client-reference`, or the SQL in UPGRADING).
- `ClientReferenceCollationListener::postGenerateSchemaTable()` (internal no-op since 1.13) and its event tag.

### Changed

- **BREAKING:** classes announced `@final` since 1.5 are now `final`: `DependencyInjection\Configuration`, the admin and
  public controllers and the form types.
- The bundle re-loads a contact form that another entity manager loaded (the application's `find()`, a route value
  resolver) by id in its own manager before a submission refers to it, so it is never persisted as a new row; and its
  private manager refuses to write an application entity that ended up in it (a clear `LogicException`, nothing
  written).
- Demo: on the 2.0 APIs (upload port, notifiers on scalar accessors) with a migration that backfills and drops
  `client_id`.

### Added

- `nowo:contact-form:backfill-client-reference` (`--dry-run`): copies `client_id` into an empty `client_reference`
  before the 2.0 schema migration drops the column; idempotent, never overwrites a reference.

### Security

- After 2.0.0 the 1.x line receives security fixes for 6 months: Moderate and above are backported to the last 1.x
  minor; Low ones are fixed in 2.x only (`.github/SECURITY.md`).

## [1.13.1] - 2026-11-20

### Fixed

- Accessibility: the `ContactPhoneType` widget names its group (the field label) and both controls
  (`nowo_contact_form.public.phone_prefix` / `phone_number`, 7 locales), so the prefix select and the number input
  are no longer unlabelled (axe `label` / `select-name`, WCAG 1.3.1 / 4.1.2).

## [1.13.0] - 2026-11-20

### Added

- `doctrine.private_entity_manager` (REQ-ARCH-001 rule 6, zero-config): `true` makes the bundle read and write its
  entities through a private entity manager of its own, created on the connection, mapping and event manager of
  `doctrine.entity_manager` (else the default entity manager). Same tables, no other configuration. A contact form
  write (public submission, `ContactSubmissionRecorderInterface::record()`, admin save or delete, retention cleanup)
  then never flushes the application's pending changes, and a failed bundle write closes only the private manager
  (replaced on the next use). The private manager is dropped at every request, Messenger message and console command
  boundary (FrankenPHP worker mode with the kernel reset off included) and at `kernel.reset`. Built on the private
  entity manager kit of `nowo-tech/transaction-doctrine` 1.9. Submission ids stay database identities.
- Host-flush probe: while the bundle flushes the application's manager (`doctrine.private_entity_manager` unset or
  false, and `doctrine.entity_manager` unset or naming the default manager), each bundle flush first reports every application entity class with pending changes in the flushed manager, once per class and
  request / message / command: *"Your pending changes to App\X were flushed by NowoContactFormBundle; 2.0 no longer
  does."* (`E_USER_DEPRECATED`). Read-only: nothing is flushed, cleared or reset by it.

### Deprecated

- Without `doctrine.entity_manager` (or with it naming the default entity manager), leaving
  `doctrine.private_entity_manager` unset or setting it to `false` triggers a deprecation notice when the container is built (one text for each). 2.0 removes the option: the private entity
  manager is the only mode unless `doctrine.entity_manager` is set. Set it to `true` to opt in now. See UPGRADING
  "To 1.13.0".

### Changed

- Requires `nowo-tech/transaction-doctrine` ^1.9.1 (host-flush probe and private entity manager kit).
- Demo: aligned with UiKit. The masthead menu uses `nowo-ui-menu` / `nowo-ui-link` with `demo-nav-*` test ids, the home page uses the UiKit page header, and `public/css/demo.css` is down to the layout of the bundle's own phone widget (the unused `.demo-code` rule is gone).

### Fixed

- The generated schema keeps the `nowo_contact_submission.form_id → nowo_contact_form` foreign key (`ON DELETE
  CASCADE`) and its index on MySQL and MariaDB. From 1.7.0 to 1.12.1, with `doctrine/dbal` 4.5 or later, the
  `client_reference` collation listener replaced the submission table during schema generation and the ORM schema tool
  then added the table's foreign keys to the replaced one, so `doctrine:schema:update` / `doctrine:migrations:diff`
  dropped them: deleting a form left its submissions and values behind, out of reach of the retention cleanup. The
  listener now applies the collation on `postGenerateSchema`, once every foreign key exists. PostgreSQL and SQLite
  were not affected. See UPGRADING "To 1.13.0" to find orphaned submissions and add the key back.
- Demo: a migration adds the `row_version` columns of 1.12 (`nowo_contact_form`, `nowo_contact_form_field`); a fresh
  `make up` failed at `app:seed-contact-demo` with "Unknown column 't0.row_version'".

## [1.12.1] - 2026-11-20

### Fixed

- A refused stale edit now also cancels the orphan removals scheduled on the edited collections (translations) and
  refreshes every child, snapshot included, so a later flush of the same manager deletes no translation. The shipped
  admin forms cannot remove a translation (`allow_delete` is false), so this hardens hosts that reuse the guard and the
  forms of their own.

### Changed

- Requires `nowo-tech/transaction-doctrine` ^1.8.1 (fixes GHSA-9wh3-m3m5-jffx and GHSA-65w2-9r4h-848g).

## [1.12.0] - 2026-11-20

### Added

- **Admin edits are checked against a row version (REQ-RUNTIME-003 rule 4, lost update).** New integer column
  `row_version` (default 1) on `ContactForm` and `ContactFormField` (attribute and XML mapping). The form edit page
  carries it as a hidden `rowVersion` field, the field wizard keeps the version of its first page to the last step
  (`flowBaseVersion`), and the save advances it with one atomic compare-and-swap `UPDATE` inside the save's transaction
  (`RowVersionGuard`, new `ContactFormRepository::saveEdit()` and `ContactFormFieldRepository::saveEdit()`). A page that
  another admin's save has outdated is answered **409** with `X-Error-Code: CONTACT_FORM_STALE_VERSION`: the page again
  with a "changed by someone else, reload" message (the typed text is kept on the form edit; a stale wizard starts again
  on the stored field), nothing written, no `Retry-After` (a domain answer, not `CONFLICT_001` / `CONFLICT_002`).
  Translation key `nowo_contact_form.admin.stale_version` in the seven catalogues.
- Real-database race tests (MySQL 8.4, MariaDB 11.4, PostgreSQL 16): two admins on the same form, a simultaneous form
  edit and field edit against a second process holding the row lock, and a lock timeout that stays `CONFLICT_001`.

### Changed

- **Schema: add `row_version INT DEFAULT 1 NOT NULL` to `nowo_contact_form` and `nowo_contact_form_field` before you
  deploy** (the bundle ships no migrations; see UPGRADING).
- Custom admin templates that list the form fields one by one must render `form.rowVersion` (`form_rest()` does).
- `docs/CONCURRENCY.md`: the "later save wins" residual risk of the admin edits is closed.

## [1.11.1] - 2026-11-19

### Fixed

- **Commit tracking follows a host mapping on a non-default manager (audit UE3-CF-1).** With
  `conflict_response.commit_tracking: bundle` and `doctrine.entity_manager` unset, the bundle's commit-tracking
  middleware wrapped only the default manager's connection, while the runtime resolver (`getManagerForClass()`) could
  return another manager whose mapping covers `Nowo\ContactFormBundle\Entity`: a commit there earlier in the request
  then answered `CONFLICT_001` (with `Retry-After`) instead of `CONFLICT_002`. The middleware now wraps the default
  manager's connection and the connection of every manager that maps the bundle entities. With
  `doctrine.entity_manager` set nothing changes.
- **A stray `CommitLedger` service no longer silences `CONFLICT_002` (audit UE3-CF-2).** The bundle dropped its own
  ledger and middleware whenever a `Nowo\TransactionDoctrine\WriteUnit\CommitLedger` service existed. It now does so only
  when transaction-doctrine's tagged `nowo_transaction_doctrine.commit_tracking_middleware` exists too (its
  `commit_detection` on); a ledger nothing feeds is ignored and the bundle keeps its own tracking.

### Changed

- **Requires `nowo-tech/transaction-doctrine` ^1.7.1** (was ^1.6): DBAL 3 `Connection::commit()` returns `true` again
  through the commit-tracking middleware the bundle registers (transaction-doctrine 1.7.0, audit UE-CF-1), and Messenger
  wrappers are read through the bounded walk (1.7.1). The bundle runs no write units of its own, so
  `WriteUnit::forManagers()` is not used: there is no replay that could clear the host's manager.

## [1.11.0] - 2026-11-19

### Added

- Concurrency (REQ-RUNTIME-003): a lock conflict (deadlock, lock wait timeout, serialization failure) on a route of the bundle answers **409** with `X-Conflict-Code: CONFLICT_001` and `Retry-After` when nothing of the request was committed, or `CONFLICT_002` without `Retry-After` when part of it was (commits counted by nowo-tech/transaction-doctrine's ledger and request mark when its bundle is registered with `commit_detection`, else by its commit-tracking middleware on the bundle's own connection). New `conflict_response.status` (409 or 503), `conflict_response.retry_after` and `conflict_response.commit_tracking` (`bundle` default, `all`, `off`) options; unset, they follow `nowo_transaction_doctrine.conflict_response`. Host routes are untouched. See [CONCURRENCY](CONCURRENCY.md).
- `docs/CONCURRENCY.md`: write paths, conflict codes, host options and residual risks.
- CI: **Real databases (MySQL 8.4, MariaDB 11.4, PostgreSQL 16)** job on DBAL 3 and 4 running two-connection race tests (public submission against the retention purge, a locked form, a commit then a conflict, two admin edits of one form), and **Dependency floor** job (lowest nowo-tech/transaction-* versions, demo lock check with `.scripts/check-demo-lock.py`). `make test-with-db` / `make down-db` run the race tests locally.

### Changed

- Requires `nowo-tech/transaction-contract` ^1.0 and `nowo-tech/transaction-doctrine` ^1.6.
- An admin save refused by a unique key (the same slug, field name or translation saved twice at once, or a slug or name already used) answers 409 with `X-Error-Code: CONTACT_FORM_DUPLICATE_KEY` instead of a 500. It carries no `X-Conflict-Code`.
- `nowo:contact-form:cleanup-submissions` exits with code 1 and "A lock conflict … Run the command again" when a chunk meets a lock conflict, instead of an uncaught exception; other failures are unchanged.

### Fixed

- A deadlock or lock wait timeout on the public form or the admin pages answered a 500 that told the client nothing (contention only: no data loss; no GHSA).
- A failed retention purge chunk left the bundle's entity manager closed for the rest of a long-running process; it is now replaced (only when closed).

### Demo

- The demo shell is UiKit's admin layout with UiKit's default theme (REQ-DEMO-014): the Bootstrap CDN stylesheet and scripts, the hand-written navbar/card shell, the Bootstrap form theme and the unused `icon_demo` templates are gone; the demo requires `nowo-tech/ui-kit-bundle`. No bundle runtime change.

### Documentation

- Spec Kit baseline: `code-inventory.md` maps all 122 `src/` files again (20 files added in 1.7–1.9 were missing: client references, file upload ports, entity manager isolation, collation, `SafeRelativePath`), the coverage summary is recounted from the tables, and `spec.md` gains `FR-SEC-002`, `FR-SEC-003` and `FR-SVC-007` (REQ-SPECKIT-001/003).

## [1.10.0] - 2026-11-13

### Added

- **`client_reference` declared as an identity key for the REQ-SEC-006 gate.**
  `Collation\ContactFormExactKeyColumns` declares `client_reference` of the submission table (with the configured
  `doctrine.table_prefix` applied, so it names the table the host really has) as a column that must be in a binary
  NO PAD collation. The contract comes from the dependency-free
  `nowo-tech/migrations-kit-contracts`; the service is tagged by autoconfiguration, so a host that also installs
  MigrationsKitBundle gets `nowo:migrations:check-key-collations` failing on it if it is not — including a table
  created before 1.7, converted by hand, or restored from a dump, which `ClientReferenceCollationListener` cannot
  see. A host without MigrationsKitBundle simply never reads the tag. `ip_hash` is deliberately not declared: it is
  written and exported, never used as a lookup key.
- **New `mysql-schema` CI job** (MySQL 8.4 and MariaDB 11.4) running
  `tests/Integration/Collation/ContactFormExactKeyColumnsTest`: it creates the schema from the bundle's own mapping
  with the real collation listener and asserts the collation the database actually ends up with.

## [1.9.0] - 2026-11-13

### Added

- **XML mapping of the six entities (REQ-ARCH-001 rule 2):** `src/Resources/config/doctrine-xml/*.orm.xml`, the same
  tables, columns, indexes, constraints and associations as the attributes (`XmlMappingParityTest` compares the
  metadata and the schema with both naming strategies). New option `doctrine.mapping_type` (`attribute` by default,
  unchanged; `xml`) registers it on `doctrine.entity_manager` (or the default manager) for hosts whose managers load
  XML mapping only; `NowoContactFormExtension::XML_MAPPING_DIR` points at the directory for hosts that map it
  themselves.
- **`docs/ARCHITECTURE.md`:** ports, SPI, events, persistence, the standard Symfony and DDD host paths, the
  REQ-ARCH-001 status per rule, and what waits for 2.0 (the rule 6 default: the default entity manager is flushed
  unless `doctrine.entity_manager` is set).

## [1.8.2] - 2026-11-13

### Fixed

- **Unit boundary tracker: per-worker message depth, request stack (audit NX CR1–CR3).** The tracker kept one
  process-wide "message in flight" flag and judged a main request outermost without looking at other main requests.
  A Messenger worker run in-process inside a message handler ended the outer message, so the inner worker's messages
  and a main request handled later by the outer handler cleared the outer unit (CR1); a main request handled
  in-process inside another main request cleared the outer one (CR2); a message skipped by a
  `WorkerMessageReceivedEvent` listener (`shouldHandle(false)`) stayed in flight until the worker stopped (CR3). It now
  keeps a stack of the running workers (`WorkerStartedEvent` / `WorkerRunningEvent` / `WorkerStoppedEvent`), each with
  its own message, and a stack of the main requests in flight, popped by their own `kernel.finish_request` /
  `kernel.terminate` (unbalanced events heal); a skipped message ends with its received event or at its worker's next
  `WorkerRunningEvent`. Message boundaries clear only outside another message. No configuration change.
- **Unit boundary tracker: aborted worker runs, skip read, nested terminate (audit OB).** A Messenger run aborted by an
  exception thrown out of `Worker::run()` (a throwing received, handled or running listener) left its worker "in
  flight", so inside a long-running command every later worker's messages stopped clearing (OB-M1) and the worker stack
  grew with every aborted run (OB-L1); the tracker now holds weak references to the worker and to the received event of
  the message in flight, and drops a run as soon as either is gone. The `shouldHandle(false)` read at the end of a
  received event no longer ends an outer message when a listener already ended the skipped one (OB-L2). The
  `kernel.terminate` of a main request handled in-process inside another one no longer clears the outer request nor
  resets the tracker (OB-L3). Note: in hosts with Messenger, DoctrineBundle's own subscriber clears every manager after
  each message, so a worker run inside a handler keeps the bundle's pending events and memos, not the identity map.
  Audit OB2-L1: a main request also drops the requests left in flight when the oldest one is not the kernel's main
  request (host code left the `RequestStack` unbalanced, then a request threw out of `HttpKernel::handle()`), so the
  next requests keep clearing instead of never clearing again for the rest of the worker's life.
- DoctrineBundle 3.4: bundle entities resolved to the default manager when a dedicated manager is configured.
  DoctrineBundle 3.4 `auto_discover_entities` (on by default for a manager without `mappings` and `auto_mapping`, with
  Symfony 7.3+ and doctrine/orm 3.6+) gives that manager's metadata driver chain a default attribute driver, which
  claims every `#[ORM\Entity]` class. With `doctrine.entity_manager` set, `getManagerForClass()` then answered the
  host's default manager, and the contact form repositories queried its database ("no such table"). The compiler
  pass now also registers a driver that maps nothing for the contact form entity namespace on every other manager
  (`ExcludedEntityNamespaceDriver`, only the public `addDriver()` of the `doctrine.orm.<manager>_metadata_driver`
  chain), so the entities resolve to the configured manager on DoctrineBundle 2.x, 3.3 and 3.4+. Affected in practice:
  1.7.0 to 1.8.1 (every release with `doctrine.entity_manager`; all allow `doctrine/doctrine-bundle` `^3.0`) with
  DoctrineBundle 3.4.0 or later.

## [1.8.1] - 2026-11-12

### Fixed

- **Console boundary counter could leak in a long-lived process (FrankenPHP worker, kernel reset false; audit NM).**
  `ContactFormEntityManagerClearSubscriber` counted running commands with `++` on `console.command` (priority 4096) and
  `--` on `console.terminate` (priority -4096). A terminate listener in between that threw or stopped the propagation,
  or a `console.error` listener that threw (Symfony then skips `console.terminate`), left the process "inside a command"
  for good, and the bundle's own entity manager (forms and submissions, personal data) was then never cleared again
  between HTTP requests. A `console.command` listener above 4096 that stopped the propagation in a nested command made
  the nested end clear the outer unit mid-run. Each console run is now a frame on a stack keyed by its `Command` object
  and its input (a command that runs itself in-process is a new frame), pushed at `console.command` priority
  `PHP_INT_MAX` with the outer state it started in (message in flight, main requests in flight) and removed, restoring
  that state, by its own `console.terminate` at priority `PHP_INT_MAX`; a terminate without a frame changes nothing.
  `console.error` (priority `PHP_INT_MAX`) marks the frame as failing: when an error listener throws, the frame is
  dropped at the next main request, message, command or worker stop. The outermost clear still runs at
  `console.terminate` -4096. Main requests are tracked per `Request`, so a nested main request no longer ends the outer
  one early, and the end of a main request or message restores the frames it started with (audits NM and NL2-v). The
  Messenger and `kernel.terminate` bookkeeping also runs at `PHP_INT_MAX` (the clears keep their priorities), a main
  request also saves the message state, and a top-level `kernel.terminate` forgets the requests whose end never ran (a
  `kernel.exception`, `kernel.finish_request` or `kernel.terminate` listener threw), so no `Request` is kept and a later
  top-level command clears again (audit NR-a). Tests run a real console `Application` and `HttpKernel` on one dispatcher
  without the services resetter.

## [1.8.0] - 2026-11-12

### Added

- **Framework-free file upload port (REQ-ARCH-001 rules 1 and 3).** `Upload\ContactFormFileUploaderInterface::store(
  UploadedContactFile, ContactFormFileTarget): string`. `UploadedContactFile` is a bundle VO (`openStream()`,
  `moveTo()`, `getClientName()`, `getClientExtension()`, `getSize()`, `getMimeType()` detected on the server); its
  values live in an internal `WeakMap`, so VarDumper, `var_export()`, `print_r()`, `json_encode()` and `(array)` casts
  show no temporary path or client name, and it cannot be cloned or serialized. `ContactFormFileTarget` carries the
  form and field ids and names, the locale and the field options. `file_upload.service`, an alias or a decorator of the
  new port is used by the bundle's consumers (public form normalizer, admin field wizard).
- `ContactFormFileException` for files that cannot be read or moved.
- `ContactSubmissionNotification` id and scalar accessors: `getSubmissionId()`, `getLocale()`, `getClientReference()`,
  `getClientLabel()`, `isAnonymous()`, `getCreatedAt()`.
- `Service\SubmissionRetentionCleanerInterface` (rule 1), aliased to `SubmissionRetentionCleanupService`; the cleanup
  command depends on it.
- `ContactFormSubmissionValueNormalizer::normalize()` takes an optional `$locale` (given to the file target).
- Tests: old-versus-new upload equivalence through the real public form (accepted and rejected files: size limit,
  server-side MIME allowlist, spoofed extension, script and SVG content, traversal and backslash client names; same
  status, same stored value, same data seen by the storage, same moved file), a DDD host kernel whose adapter maps the
  VO to its own domain port, and `lint:container` kernels for the new port only, the deprecated port only, both, a
  decorator of the new port, and `file_upload.service` with each kind of service.

### Changed

- `file_upload.service` is wired by the new `ContactFormFileUploaderPass`: the new port's alias points at the service
  when it implements that port; the deprecated alias (marked deprecated) only when it implements the deprecated one.
  The bundle never injects the deprecated alias unless the host is on that port only, or decorates it (a decorator
  of the deprecated port keeps that port selected, so it is never skipped, unless the new port is decorated too).
- The mailer notifier reads the notification's scalars; for a client without a label the "Client:" line shows the
  client reference (was the integer `client_id`, empty for non-integer ids).
- The null handler's exception message names `ContactFormFileUploaderInterface`.

### Deprecated

- `Service\ContactFormFileUploadHandlerInterface` and its service alias (use `ContactFormFileUploaderInterface`); a
  service implementing only it still works and triggers a runtime deprecation per upload. Removed in 2.0.
- `ContactSubmissionNotification::getSubmission()` (use the id and scalar accessors). Removed in 2.0.

Upload validation (`file_upload.max_size` / `mime_types`, per-field options) is unchanged. REQ-RUNTIME-002: no new
service state (the VO data is a `WeakMap` keyed by the per-request VO); the 1.7.1 `ContactFormEntityManagerClearSubscriber`
is unchanged.

## [1.7.1] - 2026-11-12

### Fixed

- **Worker state (REQ-RUNTIME-002 rule 4).** With `doctrine.entity_manager` set (1.7.0), the bundle never cleared its
  own manager. Where the services resetter does not run between units of work (a host that removes, replaces or
  bypasses `services_resetter`, or drives `http_kernel` directly; Messenger consumers started with `--no-reset` and
  without DoctrineBundle's `DoctrineClearEntityManagerWorkerSubscriber`; long-running console commands), forms and
  submissions (personal data) loaded by the admin, a command or a message handler stayed managed across requests:
  memory grew with admin browsing, and a submission edited or deleted by another worker or process was shown with its
  old values. With the stock Symfony kernel, `FRANKENPHP_RESET_KERNEL=false` alone is not affected: `Kernel::handle()`
  still runs the resetter before every request. Affected: 1.7.0 with `doctrine.entity_manager` set. No cross-user
  disclosure: the admin access check still runs on every request.
  The new internal `ContactFormEntityManagerClearSubscriber` (same policy as ApiStudioBundle 1.12.1
  `EntityManagerBoundarySubscriber`) works at every OUTERMOST unit-of-work boundary:
  - the main `kernel.request` and `kernel.terminate`, only outside a console command and a Messenger message (an
    in-process `HttpKernel::handle()` from a command or a handler does not clear the unit that runs it);
  - a Messenger message received, handled or failed;
  - the outermost console command's start and end, only outside a message and outside a main request. A command run
    in-process from another command, a message handler or a controller (`Application::doRun()`) does not clear the
    outer unit's manager.

  State is a console depth counter, a message flag (unset on handled, failed and `WorkerStoppedEvent`) and a request
  flag (set on the main `kernel.request`, unset on its `kernel.finish_request`). At each of these boundaries an open
  manager is always cleared, so an unflushed change of a finished or abandoned unit, such as an invalid admin POST or
  translations added on a GET, is discarded and never written by a later, unrelated flush such as a visitor's
  submission. A closed manager is recreated by name. No other manager is touched, and nothing is wired when
  `doctrine.entity_manager` names the host's default manager (compiler-pass guard). The manager and the registry
  arrive as `IGNORE_ON_UNINITIALIZED_REFERENCE` references, so a boundary never builds them. Without
  `doctrine.entity_manager` the bundle entities live on the application's manager, which the bundle still never
  clears (host rule, see [FRANKENPHP-WORKER-AUDIT.md](FRANKENPHP-WORKER-AUDIT.md#usage-recommendations-in-worker-mode)).

### Tests

- `tests/Integration/EntityManager/WorkerBoundariesTest.php`: one kept-alive kernel with a dedicated bundle manager
  and the services resetter never called; 500 admin submission pages through `http_kernel`, 500 messages through a
  Messenger `Worker` without `ResetServicesListener` and without `DoctrineClearEntityManagerWorkerSubscriber` (every
  7th handler fails) and 500 console runs, two tenants (forms) in alternation, another worker rewriting the submission
  before every unit; empty bundle identity map after every unit, a pending host entity kept the whole time, 2 MiB
  memory margin after a 50-unit warm-up. The suite also covers:
  - nested `doRun()` from a command, from a message handler and from a controller;
  - an `HttpKernel::handle()` inside a command;
  - an abandoned unflushed edit that a later submission flush must not write, and a closed manager;
  - unit tests of the subscriber and of the compiler-pass wiring (default-manager guard).
- `symfony/messenger` added to `require-dev` (tests only).

## [1.7.0] - 2026-11-11

`client_reference` for any id type with exact binary matching, a request-free recorder and a real `entity_manager` option. See [UPGRADING](https://github.com/nowo-tech/ContactFormBundle/blob/v1.7.0/docs/UPGRADING.md#to-170).

### Added

- **`client_reference`** (VARCHAR(64), nullable) on submissions: the client id as a string for every id type (integer,
  UUID, ULID, string, Stringable). `ContactSubmission::getClientReference()` / `setClientReference()`. Non-integer ids
  are no longer lost (1.6.4 stored them as null). **Schema change** (UPGRADING). On MySQL / MariaDB the column gets a
  binary, no-pad collation in the generated schema (`utf8mb4_0900_bin` / `utf8mb4_nopad_bin`; `utf8mb4_bin` on MySQL
  5.7) so lookups by `client_reference` never match another client's id that differs in case, accents or trailing
  spaces (`ClientReferenceCollationListener`).
- **`ClientReference`** value object and **`ClientReferenceResolverInterface`** (`client_reference_resolver` option): the
  client of the public form as an id reference, without a host entity. Default adapter: `ObjectClientReferenceResolver`.
- **`ContactSubmissionRecorderInterface::record(formSlug, values, locale, ipHash, client, consentGivenAt): int`**:
  request-free write port (no Symfony form, no request), implemented by `ContactSubmissionProcessor`.
- **`doctrine.entity_manager`** option: map the entities on a dedicated entity manager only (also with `auto_mapping` on
  the default one); every read, write and reset of the bundle uses it; the build fails clearly for an unknown manager.
- `ContactSubmissionCreatedEvent` getters `getSubmissionId()`, `getFormSlug()`, `getLocale()`, `getClientReference()`,
  `getFieldValues()`, `getCreatedAt()` (captured when the event is created; `getSubmission()` stays).
- **`ContactSubmissionsDeletedEvent`** (ids + reason) after the admin delete and after each retention cleanup chunk.
- USAGE "Using it from a DDD / hexagonal host"; kernel tests for a standard host, two managers with `auto_mapping`, a
  host without `default_entity_manager`, an unknown manager and a kept-alive (worker) kernel.

### Changed

- The admin controllers and the retention cleanup get the manager of the bundle entities
  (`nowo_contact_form.entity_manager`) instead of the autowired default `EntityManagerInterface` (same manager in a
  standard host).
- The retention cleanup no longer calls `clear()` on the manager after each chunk (it could be the host's default
  manager, detaching the host's own entities in the same process); removed submissions leave the identity map with
  the flush.
- A client id that is not a 32-bit integer is now kept in `client_reference`; the `warning` log entry is written only for
  ids that cannot be stored at all (blank, longer than 64 characters, not int / string / Stringable).

### Deprecated

- `ContactSubmission::getClientId()` / `setClientId()` and the INTEGER `client_id` column: use `client_reference`.
  Removed in 2.0.

## [1.6.4] - 2026-11-10

Target 1.6.4.

### Fixed

- **Logged-in client submissions failed with HTTP 500 (affects 1.0.0–1.6.3).** `ClientLabelResolver::resolveLabel()`
  read `$client->{client_label_property}` whenever `property_exists()` was true, which is also the case for a
  **private** property: with `client_entity_class` set and the usual entity shape (`private string $email` +
  `getEmail()`, the default `client_label_property` is `email`), every submission by an authenticated client threw
  `Error: Cannot access private property` before the flush and was lost. The label is now read with Symfony
  PropertyAccess (getter / isser / hasser / method first, public property only); a failure falls back to the client
  id, then to `client`. A non-scalar, non-`Stringable` id no longer breaks the fallback. The getter is called once
  per submission. A getter now wins over a public property of the same name.
- **Client ids that are not integers were truncated (affects 1.0.0–1.6.3).** The client id was stored as
  `(int) $client->getId()` in the INTEGER `client_id` column: UUID / ULID / string ids became their leading digits or
  `0` (a `Uuid` object or any ULID became `1`), so submissions of different clients shared one `client_id`; integers
  above 2147483647 failed the flush or were clamped. Only integer ids and strings holding an integer in the signed
  32-bit range are stored now; any other id stores `client_id` null, keeps the `client_label` and logs a warning.
  Existing rows are not repaired: see UPGRADING. A submission with a `client_label` and no `client_id` is no longer shown as anonymous
  (`ContactSubmission::isAnonymous()`).

- Line breaks in the client label are replaced by spaces in the text notification e-mail (they could fake body
  lines).

### Changed

- `symfony/property-access` and `psr/log` are declared in `require` (both were already installed through
  `symfony/form` / `symfony/http-kernel`). `ContactSubmissionProcessor` takes an optional `?LoggerInterface $logger`
  as its last constructor argument; `ClientLabelResolver` an optional `?PropertyAccessorInterface`.

## [1.6.3] - 2026-10-30

Security: bundle routes are opt-in again; controllers are no longer autoconfigured, so a host's routing.controllers import does not expose them (REQ-SF-004 rule 7). See [UPGRADING](UPGRADING.md#to-163).

### Security

- **Contact form routes registered without being imported (REQ-SF-004 rule 7):** the controller services were autoconfigured, so on Symfony >= 7.3 their `#[Route]` tagged them `routing.controller` and a host's default `controllers: { resource: routing.controllers }` registered every bundle route — the unauthenticated public form (`GET|POST /{_locale}/contact/{slug}`, `/contact/{slug}`) and the admin pages at the root, without `web_ui.path_prefix` — even when the host never imported `@NowoContactFormBundle/Resources/config/routes.yaml`. (The admin routes stayed behind `ContactFormAdminAccessSubscriber`, which guards by route name.) The controllers are now registered with `autoconfigure: false` and explicit `controller.service_arguments` / `container.service_subscriber` tags: the routes exist only where the host imports `routes.yaml`. Regression test with a kernel whose routing is only `routing.controllers`.

## [1.6.2] - 2026-10-30

ContactForm: 1.x admin layout bridge wired (Twig autowired by type) See [UPGRADING](UPGRADING.md#to-162).

### Fixed

- **1.x admin layout bridge never used:** `ContactFormPages` received `null` instead of the Twig environment because
  `#[Autowire('@?twig')]` is not an optional reference (the attribute keeps `?` in the service id, `"?twig"`, and the
  nullable argument turned the missing service into `null`). A configured 1.x `web_ui.layout_template` was therefore
  extended directly instead of through the deprecated `admin/_legacy_layout.html.twig` bridge. The argument is now
  autowired by type; a kernel test (`BundleWiringTest::testLegacyAdminLayoutIsWrappedInTheBridge`) covers the wiring.

## [1.6.1] - 2026-10-28

Performance: retention cleanup loads, removes and flushes expired submissions in chunks of 500. See [UPGRADING](UPGRADING.md#to-161).

### Performance

- **Retention cleanup in chunks.** `SubmissionRetentionCleanupService::cleanup()` called `find()` for every expired
  submission and removed them all in one flush (a 50 000-row backlog lived in one unit of work). Submissions are now
  loaded with one `findBy(['id' => …])` per chunk of 500, then flushed and cleared per chunk.

## [1.6.0] - 2026-10-27

UiKit page contract, Playwright e2e + screenshots, 100% coverage; SEC-004 hardening: open redirect fix (GHSA), http(s) privacy URL, controller-class guard, CSRF/roles compile checks, length caps, rate limiting See [UPGRADING](UPGRADING.md#to-160).

### Security

- **Open redirect in the admin locale switch (CWE-601, affects 1.0.0–1.5.1).** `{prefix}/locale/{locale}?redirect=`
  accepted any value starting with `/` but not `//`: `/%5Cevil.example/`, `/%09/evil.example/` or `%5C%5Cevil.example`
  were followed by browsers to another host. The `redirect` parameter and the same-host `Referer` fallback now go
  through `Security\SafeRelativePath` (single leading `/`, no backslash / whitespace / control character, no `.` /
  `..` segment even percent-encoded, inside `web_ui.path_prefix`).
- The admin access guard keys on the admin controller classes, not only on route names (a host route `name_prefix`,
  fragments and sub-requests are now guarded).
- The admin UI refuses to compile without form CSRF protection and a CSRF token manager; `symfony/security-csrf` moves
  to `require`. An empty `security.access_roles` with the default checker, and `security.allow_unauthenticated` in the
  `prod` environment or in any non-debug kernel outside `test*` environments, fail the container compilation.
- Privacy policy URL: `http(s)` only (`Url` constraint, `https` default protocol); a stored `javascript:` / `data:` value
  is no longer rendered as a link.
- Retention: `retentionDays` is validated (0 to 3650) and the cleanup skips forms with 0 or a negative value (a
  negative value used to make every submission expire).
- Public form: values are length-capped (`public_field_max_length`, text 255, textarea 10 000, phone 32), every POST
  counts against the rate limit (valid or not), and `public_submission_rate_limit.limiter` accepts a
  `symfony/rate-limiter` factory for atomic counting.
- Consent-label sanitizer drops comments, processing instructions and CDATA and rejects `/\host` links.
- Field wizard: a tampered hidden field type is a validation error (no 500); field names must match
  `^[a-z][a-z0-9_]*$` and cannot be `gdpr_consent` / `_token` (checked on every step, including the hidden name of the
  later steps); file fields are refused without a
  `file_upload.service`; the notification e-mail is validated; admin name / slug / URL lengths match the columns.
- Flex recipe: the separate `security_nowo_contact_form.yaml` (a second `access_control` list, refused by Symfony) is
  replaced by a post-install note.

### Added

- **UiKit page contract (REQ-UI-003).** The admin pages extend the UiKit scaffolds — `page/list` (contact forms,
  fields, submissions), `page/form` (contact form), `page/wizard` (field wizard over the Symfony FormFlow) and
  `page/show` (submission) — and fill data blocks only; `Ui\ContactFormPageFactory` builds the view models (page
  headers with back links, columns, row actions, `Pagination`, `EmptyState`, detail sections, wizard steps) and
  `Ui\ContactFormPages` resolves the layouts and per-page templates. The public contact form is a unique page on the
  UiKit guest layout. Contract test `tests/Integration/Contract/PageContractTest.php` (UiKit `PageContractTestCase`,
  strict missing-translation rule) and `LegacyLayoutBridgeTest`.
- Delete actions on the contact form and field lists, in the contact form delete zone and in the submission header,
  behind the UiKit confirm `<dialog>` (POST + CSRF-only FormKit form); the routes existed but had no button.
- Canonical configuration keys: `web_ui.path_prefix`, `web_ui.public_layout_template`, `web_ui.templates.<page>`
  (`form_index`, `form_form`, `field_index`, `field_form`, `submission_index`, `submission_show`, `public_form`).
- Demo: UiKit host layouts (`templates/layouts/`), seeded submissions inbox (`app:seed-contact-demo
  [--reset-submissions]`), Playwright e2e (`make test-e2e`, also in `release-check`) and WebP README screenshots
  (`make demo-screenshots`) — REQ-DEMO-013.
- Docs: `docs/TEMPLATES.md` (pages → scaffolds, unique page, per-page overrides, REQ-TWIG-001 freeze rule, upgrade-safe
  alternatives, recovery procedure and `<subpath>` table); USAGE / CONFIGURATION / INSTALLATION updated.

### Changed

- `web_ui.layout_template` defaults to `null` (= `nowo_ui_kit.layouts.admin`); the CSS stack, icon set and row-action
  display are inherited from `nowo_ui_kit`. The FormKit `contact_form` profile seed is framework neutral
  (`nowo-ui-input`, no row classes) and sets `convention_requires_translation: true`; the admin templates no longer
  force `bootstrap_5_layout.html.twig` — the host form theme applies.
- `ContactPhoneType` and its form theme carry no Bootstrap classes (`.nowo-contact-form-phone`, `role="group"`).
- `ContactPhoneInputAvailability` checks that the PhoneInputBundle `PhoneType` is a form type and accepts a forced
  answer (`new ContactPhoneInputAvailability(true|false)`); a phone field set to the Phone Input widget falls back to the
  Symfony prefix widget when the type is missing, instead of disappearing from the form.
- `nowo-tech/ui-kit-bundle` ^2.15.3, `nowo-tech/form-kit-bundle` ^2.13.3.
- PHPUnit: native deprecation gate (`failOnDeprecation`, `ignoreSuppressionOfDeprecations`,
  `ignoreIndirectDeprecations`), `failOnRisky` and `failOnWarning` (REQ-SF-005); the 21 risky integration tests (error
  handlers removed in `tearDown()`) are fixed.
- Coverage: no `<exclude>` left in `phpunit.xml.dist`; the gate is 100% PHP lines in `make test-coverage`,
  `composer coverage-check` and the CI coverage job (REQ-TEST-003).

### Deprecated

- `admin_route_prefix` (use `web_ui.path_prefix`), `web_ui.css_framework` / `web_ui.icon_set` (set `nowo_ui_kit.*`).
- A `web_ui.layout_template` that does not render the UiKit canonical blocks is wrapped in the
  `admin/_legacy_layout.html.twig` bridge with a deprecation (removed in 2.0).
- Twig globals `nowo_contact_form_layout_template`, `nowo_contact_form_css_framework`, `nowo_contact_form_icon_set`
  (the pages no longer read them).

### Removed

- Local chrome: `admin/layout.html.twig` (loaded Bootstrap from a CDN), `admin/base.html.twig` (inline locale-switch
  and `window.confirm()` script), `admin/_pagination.html.twig`, `admin/_locale_switch.html.twig`. The interface
  language switch moves to the host layout (route `nowo_contact_form_admin_switch_locale` unchanged).

### Fixed

- Field wizard: editing an existing field saved nothing (the FormFlow returns the session copy; it is now applied to
  the managed field), and the step data hooks never ran because Symfony does not dispatch `*_SET_DATA` on
  `inherit_data` steps — the select option labels per locale were missing, and editing a phone / select field showed
  empty prefixes / machine names. The flow now hands the field to each step (`ContactFormFieldStepDataInterface`).
- Contact form admin: a blank name, slug or title is a validation error instead of a 500 (`TypeError` on the setter).
- Placeholder convention keys (`contact_form.name.placeholder`, …) no longer leak as raw text into the admin forms.
- The admin interface language also applies under a custom `web_ui.path_prefix` (route-name match instead of the
  hard-coded `/admin/contact-forms` path).

#### Template contract

| Page | Template | Scaffold | Data blocks |
| --- | --- | --- | --- |
| Contact forms | `admin/form/index.html.twig` | `page/list` | `nowo_ui_list_row` |
| Contact form | `admin/form/form.html.twig` | `page/form` | `nowo_ui_form_body` |
| Fields | `admin/field/index.html.twig` | `page/list` | `nowo_ui_list_row` |
| Field wizard | `admin/field/form.html.twig` | `page/wizard` | `nowo_ui_wizard_step` |
| Submissions | `admin/submission/index.html.twig` | `page/list` | `nowo_ui_list_row` |
| Submission | `admin/submission/show.html.twig` | `page/show` | — |
| Public form (unique) | `public/contact_form.html.twig` | guest layout | `nowo_ui_page_header`, `nowo_ui_content` |

The page variable is `page` (UiKit view model); the 1.x variables `forms`, `fields`, `submissions`, `page` (int),
`pages`, `total`, `pageSize`, `form`, `flow`, `deleteForm` are gone (`contactForm`, `field`, `isNew`, `currentStep`,
`submission` remain).

## [1.5.1] - 2026-10-24

Bundle views render form bodies through the child loop (REQ-TWIG-003). See [UPGRADING](UPGRADING.md#to-151).

### Changed

- **Twig (REQ-TWIG-003):** `admin/form/form.html.twig` and the field wizard `admin/field/form.html.twig` render their fields through the child loop (`{% for child in form %}` + `form_row(child)`) instead of one `form_row`/`form_widget` per field (translations keep the locale tabs partial); `public/_form_fields.html.twig` skips already-rendered children. Demo: `icon_demo/_background_fragment.html.twig` uses the child loop.

## [1.5.0] - 2026-10-21

Dependency refresh, @final controllers/forms, Symfony-form delete button, coverage gate in test-coverage, CI static analysis and demo smoke. See [UPGRADING](UPGRADING.md#to-150).

### Changed

- Dependencies refreshed (Composer and pnpm/npm lock files of the bundle and its demos, campaign 2026-10-19).
- `.php-cs-fixer.dist.php`: `new ParallelConfig(2)` (REQ-CS-001).
- Controllers, form types and `Configuration` are marked `@final` (real `final` in 2.0): they are not extension points; decorate or replace the services instead (REQ-PHP-001). See [UPGRADING](UPGRADING.md).
- The submission delete button is rendered with a Symfony form (`form_start` / `form_end`, same `_token` id) instead of raw `<form>` / `<input>` markup (REQ-TWIG-005).
- `make test-coverage` prints the PHPUnit text summary, publishes `coverage-php.txt` and fails under 99% lines (`coverage-check` is now an alias); `release-check` starts with `ensure-up` and runs `check-no-raw-html-form` and `validate-translations`, which now also checks key parity (REQ-MAKE-002, REQ-MAKE-004, REQ-TEST-008).
- CI: static-analysis job (PHPStan, Rector dry run, Igor) and a `Demo smoke` workflow; `make demo-smoke` / demo `release-verify` require a final HTTP 200 (REQ-CS-006, REQ-TEST-011).
- `docs/CONFIGURATION.md` lists the supported locales (REQ-I18N-002); README coverage figure refreshed to 99.62% (REQ-TEST-003); `make help` follows the standard block order; the co-author check accepts git worktrees.

## [1.4.1] - 2026-10-20

Documentation: wave-1 REQ compliance (README, CONTRIBUTING, issue templates, Spec Kit inventory). See [UPGRADING](UPGRADING.md#to-141).

### Changed

- Documentation: wave-1 REQ compliance — canonical issue templates, README documentation list order (CI/PSR/Coverage under Additional documentation), CONTRIBUTING Cursor Agent queue settings (REQ-IDE-006), tables of contents on long docs, demo compose project name `contact-form-bundle-demo-symfony-8`, Spec Kit inventory refresh (94/94).

## [1.4.0] - 2026-10-19

Translation tabs use FormKit 2.13 locale_tabs through the UiKit 2.5 partial (default locale first, required and error markers) and the admin layout drops the Bootstrap CDN script; requires FormKit ^2.13 and UiKit ^2.5.1. See [UPGRADING](UPGRADING.md#to-140).

### Changed

- **Translation tabs** (contact form edit and field wizard content step) render through FormKit 2.13 `locale_tabs`
  (mode `entries`) and UiKit 2.5's `locale_tabs` partial instead of Bootstrap tabs: the default locale
  (`kernel.default_locale` when enabled) listed first and marked `★`, every locale marked `*` (title / label required),
  invalid tabs marked `!` and opened first, `aria-invalid` on invalid widgets, the locale child a hidden input,
  WAI-ARIA keyboard navigation, stacked fieldsets without JavaScript, theme slots `tabs` / `tab` / `tab_active` /
  `tab_panel`. Tabs were sorted alphabetically before. Translation entries use `error_bubbling: false`.
- `admin/layout.html.twig` no longer loads the Bootstrap JS bundle from the CDN; the admin locale menu (3+ locales) is
  a native `<details>` menu, and `admin/base.html.twig` loads the UiKit runtimes through UiKit's `scripts` partial.
- New Twig function `contact_form_admin_default_locale()`.
- Requires `nowo-tech/form-kit-bundle ^2.13` and `nowo-tech/ui-kit-bundle ^2.5.1` (UiKit 1.x is no longer supported).

## [1.3.2] - 2026-10-18

Allows nowo-tech/ui-kit-bundle 2.x (^1.4 || ^2.2) so hosts can move to UiKit 2.2. See [UPGRADING](UPGRADING.md#to-132).

### Changed

- Allows nowo-tech/ui-kit-bundle 2.x (`^1.4 || ^2.2`); the dev lock and the demo lock use 2.2.0. Templates are unchanged (compatibility release). With UiKit 2.x `nowo-ui.css` ships in `@layer nowo-ui`, so unlayered host/framework CSS wins equal-specificity conflicts with kit rules in the admin pages; to keep the 1.x cascade, override the admin `stylesheets` block and link `css/nowo-ui.unlayered.css` (UiKit 2.x only).

## [1.3.1] - 2026-10-13

### Changed

- `docs/SECURITY.md`: documents the file-upload limits (1.3.0), the default-on submission rate limit and the nested rich-text sanitizing fix (1.2.0).

## [1.3.0] - 2026-10-13

### Security

- File fields now carry a `File` constraint: max size `5M` and a document/image MIME allow-list by default (PDF, text, Word/ODT, JPEG/PNG/GIF/WebP; SVG/HTML excluded). Configurable via `file_upload.max_size` / `file_upload.mime_types` and per field via `options.max_size` / `options.mime_types`. Previously any file type and size reached the upload handler.

### Fixed

- Default admin access checker: `security.authorization_checker` is now injected through an optional reference instead of a `hasDefinition()` check in `load()` (always false in real apps, so the checker relied on autowiring and, with `allow_unauthenticated: true`, became allow-all even when SecurityBundle was installed). Without SecurityBundle the role checker denies (fail-closed); the allow-all checker is now selected in `ContactFormSecurityPass` only when `allow_unauthenticated: true` and SecurityBundle is absent.

## [1.2.0] - 2026-10-13

### Security

- Admin CRUD routes are now actually guarded: the admin access subscriber was never registered in real applications (the `services.yaml` exclusion left a placeholder definition that short-circuited `ContactFormSecurityPass`), so `security.access_roles` / custom access checkers were not enforced on admin routes. Keep host `access_control` on `admin_route_prefix` as defence in depth.
- Admin CRUD routes now return 404 when `web_ui.enabled: false`, even if the bundle `routes.yaml` is imported (previously they were served with no access check).
- Rich-text sanitizer (consent labels, rendered with `label_html`): markup nested inside an unwrapped disallowed element (e.g. `<p><img src=x onerror=alert(1)></p>`) is now sanitized too; previously it survived unchanged (XSS).

### Fixed

- `public_submission_rate_limit` (enabled by default) now receives `cache.app`; it was silently disabled in real applications because the extension could not see FrameworkBundle services while loading.
- The mailer notifier (`notifications.mailer.enabled`) is registered when `mailer.mailer` / `mailer` exists (decided in a compiler pass); previously the null notifier was always used.
- `SecurityClientResolver` now receives `security.token_storage` when SecurityBundle is installed, so submissions are linked to the authenticated client again.
- The bundle no longer replaces FrameworkBundle's `clock` service with its own `NativeClock` (which broke `MockClock`/`Clock::set()` in tests); a fallback `clock` is only defined when the application has none.

## [1.1.3] - 2026-10-13

### Changed

- CI: GitHub Actions aligned with the org baseline (`actions/checkout` v7, `codecov/codecov-action` v7, `actions/cache` v6).
- Repository: `.twig-cs-fixer.cache` is now git-ignored.

### Dependencies

- `doctrine/orm` 3.7.4 → 3.7.5 (development lock; #41).
- `nowo-tech/form-kit-bundle` 2.6.0 → 2.7.1 (development lock; #42).
- `nowo-tech/ui-kit-bundle` 1.9.1 → 1.11.0 (development lock; #43).

## [1.1.2] - 2026-10-09

### Changed

- CSP: the inline `<script>` in `admin/base.html.twig` now carries `nonce="…"` from the request attribute `csp_nonce` when it is set. The submission delete form (`admin/submission/show.html.twig`) no longer uses an inline `onsubmit` handler: it declares `data-confirm` and the admin base script confirms via a delegated `submit` listener. Added a template scan test (inline blocks must declare the nonce; no inline event handlers).

## [1.1.1] - 2026-10-09

### Fixed

- PHPStan 2.3 / doctrine/orm 3.7.4: `WorkerSafeServiceEntityRepository::findBy()`/`findOneBy()` forward `SortDirection` order values without a static-analysis error (ORM 3.7 accepts them at runtime).

### Dependencies

- Dependabot: `doctrine/orm` 3.7.3, `nowo-tech/form-kit-bundle` 2.5.4, `nowo-tech/ui-kit-bundle` 1.8.4, dev `igor-php/igor-php` 0.10, `nowo-tech/phpstan-frankenphp` 1.2.1, `phpstan/phpstan-phpunit`.
- Lock refresh: `doctrine/orm` 3.7.4, FormKitBundle 2.6.0, UiKitBundle 1.9.1; dev PHPStan 2.3.1, PHPUnit 11.5.57, Rector 2.7.0.
- Demo (Symfony 8): Symfony 8.1.8, `doctrine/dbal` 4.5.0, PhoneInputBundle 1.4.2, Twig 3.30.0.

## [1.1.0] - 2026-09-28

### Security

- Consent HTML is sanitized on admin persist (and again on render).
- Empty `security.access_roles` is fail-closed (deny) unless `allow_unauthenticated` or a custom `access_checker` is set.

### Changed

- **Doctrine ORM SortDirection:** replace string `'ASC'`/`'DESC'` in `#[ORM\OrderBy]` and QueryBuilder `orderBy`/`addOrderBy` with `SortDirection::Ascending`/`Descending` (doctrine/orm deprecation, https://github.com/doctrine/orm/issues/11313); require `doctrine/orm` `^3.7` where applicable.

## [1.0.23] - 2026-09-27

### Added

- **REQ-CS-008:** `igor-php/igor-php` (require-dev only), root `igor.json`, Composer/`Makefile` `igor` target, and `release-check` wiring for FrankenPHP worker-state audit.

### Changed

- **Worker safety (Igor):** justified `// @igor-ignore` annotations and/or `ResetInterface` / request-scoped fixes so `make igor` passes on package `src/`.

[2.1.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v2.1.1
[2.1.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v2.1.0
[2.0.3]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v2.0.3
[2.0.2]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v2.0.2
[2.0.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v2.0.1
[2.0.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v2.0.0
[1.13.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.13.1
[1.13.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.13.0
[1.12.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.12.1
[1.12.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.12.0
[1.11.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.11.1
[1.11.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.11.0
[1.10.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.10.0
[1.9.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.9.0
[1.8.2]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.8.2
[1.8.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.8.1
[1.8.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.8.0
[1.7.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.7.1
[1.7.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.7.0
[1.6.4]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.6.4
[1.6.3]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.6.3
[1.6.2]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.6.2
[1.6.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.6.1
[1.6.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.6.0
[1.5.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.5.1
[1.5.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.5.0
[1.4.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.4.1
[1.4.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.4.0
[1.3.2]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.3.2
[1.3.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.3.1
[1.3.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.3.0
[1.2.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.2.0
[1.1.3]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.1.3
[1.1.2]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.1.2
[1.1.1]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.1.1
[1.1.0]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.1.0
[1.0.23]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.0.23

## [1.0.22] - 2026-09-24

### Added

- **FrankenPHP worker (FR-WORKER-001)**: `ContactFormEntityManagerResolver`, `ContactFormEntityManagerSubscriber`, and `WorkerSafeServiceEntityRepository`; audit doc [`docs/FRANKENPHP-WORKER-AUDIT.md`](FRANKENPHP-WORKER-AUDIT.md).
- Optional trailing `$entityManagerResolver` on `ContactSubmissionProcessor` (wired by the extension).

### Fixed

- **FrankenPHP worker mode (no kernel reset):** closed EntityManager recovered on bundle routes (`kernel.request` / `kernel.exception`) and after a failed submission flush, so one DB error no longer breaks later requests on the worker.
- **FrankenPHP worker mode:** submissions (and values) are detached after event + notification so personal data does not accumulate in a long-lived identity map.
- **FrankenPHP worker mode:** `findOneEnabledBySlug()` / `findByFormOrdered()` fetch-join translations with `Query::HINT_REFRESH` so cross-worker admin edits are visible on the next public request.
- **FrankenPHP worker mode:** repositories always resolve the current manager from the registry (ORM 3 `ServiceEntityRepositoryProxy` no longer keeps a closed EM after `resetManager()`).
- **Demo (REQ-DEMO-011):** FrankenPHP image installs `pdo_mysql`; demo Doctrine migrations rewritten for MySQL (were SQLite `AUTOINCREMENT`).

[1.0.22]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.0.22

## [1.0.21] - 2026-08-24

### Changed

- **Demos:** MySQL env policy in FrankenPHP stack (REQ-DEMO-011).
- **Docs:** PHP-FIG PSR evaluation (REQ-CS-007).

### Notes

- **No API or configuration changes** for integrators unless noted above.

[1.0.21]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.0.21

## [1.0.20] - 2026-08-20

### Fixed

- **Public dynamic forms:** `DynamicContactFormBuilder` applies FormKit profile `contact_form` (`FormOptionsMerger`) so host `nowo_form_kit.profiles.contact_form.defaults.row_attr` / `attr` affect public fields (form name `public_contact`). CMS labels/help/placeholders stay as plain strings.

[1.0.20]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.0.20

## [1.0.19] - 2026-08-20

### Security

- **Flex recipe:** `when@prod` keeps `ROLE_ADMIN`, `allow_unauthenticated: false`, and tighter public rate limits; ship `security_nowo_contact_form.yaml` (`access_control` for `/admin/contact-forms`). Prefer **`^1.0.19`**.

[1.0.19]: https://github.com/nowo-tech/ContactFormBundle/releases/tag/v1.0.19

## [1.0.18] - 2026-08-19

### Security

- **CI:** run `composer audit --locked` after dependency install (REQ-SEC / P3).

## [1.0.17] - 2026-08-19

### Fixed

- Allow `doctrine/orm` 3.6.8 again (removed the temporary `<3.6.8` constraint from 1.0.16).
- Integration TestKernel uses array cache adapters so SchemaTool does not hit `DoctrineDbalCacheAdapterSchemaListener` / DBAL `Schema::edit` on DBAL 4.4.

## [1.0.16] - 2026-08-19

### Added

- `nowo_contact_form.doctrine.table_prefix` — optional prefix for entity tables (`nowo_contact_form`, `nowo_contact_submission`, …), same pattern as BlogKit / CookieConsent. Empty (default) keeps hardcoded table names.

### Changed

- Temporarily constrained `doctrine/orm` below 3.6.8 in 1.0.16 CI; lifted in **1.0.17** (prefer upgrading to 1.0.17).

## [1.0.15] - 2026-08-18

### Changed

- **Demos:** pin `nowo-tech/hot-reload-bundle` to `^1.4` with FrankenPHP Mercure/`hot_reload` (`dev`/`test` only).
- **UiKit:** Admin templates use `ui.btn` / `ui.row_actions` macros with `nowo_contact_form_css_framework` instead of hard-coded Bootstrap button classes.

## [1.0.14] - 2026-08-04

### Added

- **REQ-TWIG-004:** require `twig/extra-bundle` + `twig/string-extra`; `make check-twig-extra` in `release-check`; demos register `TwigExtraBundle`.
- **Twig-CS-Fixer:** `vincentlanglet/twig-cs-fixer`, `.twig-cs-fixer.php`, `composer twig:lint` / `twig:fix`.

### Changed

- **REQ-UI-001-kit:** Requires **[UiKitBundle](https://github.com/nowo-tech/UiKitBundle)** (`nowo-tech/ui-kit-bundle` `^1.4`). Admin `base.html.twig` loads `asset('css/nowo-ui.css', 'nowo_ui_kit')` and imports `@NowoUiKitBundle/macros/ui.html.twig` (flashes via `ui.flash`, primary list toolbar via `ui.btn` on form index). Extension implements `PrependExtensionInterface` and seeds `nowo_ui_kit` from `web_ui.css_framework` / `icon_set` when the host has not configured UiKit.
- **FormKitBundle:** depend on [`nowo-tech/form-kit-bundle`](https://github.com/nowo-tech/FormKitBundle) ^2.0. Admin form types use `FormOptionsTrait` + profile `contact_form` (`#[FormKitConfig]`). Extension prepends that profile when missing; form types are tagged `form.type` so `FormOptionsMerger` is injected.
- **Dependencies:** require `symfony/clock` (`^7.4 || ^8.0`) for the `NativeClock` fallback when the host has no `clock` service (was only `psr/clock`).

## [1.0.13] - 2026-07-30

### Added

- **Admin Twig (REQ-UI-001)**: `admin/base.html.twig` page shell extends configurable `web_ui.layout_template` and stacks `nowo_ui_styles` / `nowo_ui_scripts` with `{{ parent() }}`.

### Changed

- **Admin Twig**: Form/field/submission templates extend `admin/base.html.twig` instead of the layout global directly; default `admin/layout.html.twig` remains a full HTML root (no `parent()`).
- **Docs**: README documentation links section reorder; Configuration / Usage / inventory updated for the base layout stack.
- **Dependencies (lock)**: Symfony 7.4.x patch bumps and `nowo-tech/phpstan-frankenphp` / `phpstan/phpstan` updates in `composer.lock`.

## [1.0.12] - 2026-07-29

### Changed

- **Makefiles (REQ-MAKE-010)**: Prefer Docker Compose V2 (`docker compose`) with fallback to `docker-compose` V1 in root, demo aggregate, and `demo/symfony8` Makefiles; demo uses absolute `docker` path to avoid shadowing by a local `docker/` directory.
- **Makefiles (REQ-MAKE-009)**: Monorepo `update-deps` helpers use soft `-include` so standalone clones and GitHub Actions checkouts no longer fail on missing `../.scripts/` paths.

## [1.0.11] - 2026-07-28

### Added

- **Docs (REQ-DOCS-005 / REQ-TEST-003)**: Table of contents on long docs; `docs/COVERAGE.md` documents PHPUnit coverage exclusions.
- **Spec Kit (REQ-SPECKIT-001 / REQ-SPECKIT-003)**: Code inventory + `FR-SEC-001` for admin access checker / security compiler pass / access subscriber; pagination Twig partial mapped.
- **Dependencies**: Direct `psr/clock` requirement for clock-injected services.

### Changed

- **DI (REQ-DI-001)**: `Psr\Clock\ClockInterface` injected into submission rate limiter, submission processor, and retention cleanup (tests use `MockClock`).
- **CI / PHPUnit (REQ-SF-005)**: `SYMFONY_DEPRECATIONS_HELPER=max[direct]=0` in `phpunit.xml.dist` and CI test jobs.
- **GitHub About (REQ-DOCS-018)**: Topic `frankenphp` added.
- **Tooling**: `check-open-prs` resolves `owner/repo` from `origin` when `gh` cannot map the git remote.

## [1.0.10] - 2026-07-27

### Added

- **Tooling (REQ-REL-003 / REQ-MAKE-002)**: `make check-open-prs` (`.scripts/check-open-prs.sh`) is part of `release-check` and fails when unresolved open GitHub PRs remain.

### Changed

- **CI**: `actions/checkout` bumped from v6 to v7 (#9).
- **Docs**: `RELEASE.md` documents the open-PR gate before tagging.

## [1.0.9] - 2026-07-27

### Added

- **Flex recipe (REQ-RECIPE-001)**: Complete `.symfony/recipe` with `copy-from-recipe`, routes import, `post-install.txt`, and Flex section in `INSTALLATION.md`.
- **Admin Web UI (REQ-UI-001 / REQ-UI-002)**: `web_ui` layout/css/icon config, Twig globals, semantic `nowo-ui-*` hooks; `security.access_roles` + `ContactFormAccessCheckerInterface` + admin access subscriber; host firewall guidance.
- **Pagination (REQ-PERF-001)**: Admin form and submission lists paginated via `web_ui.list_page_size` (default `20`).

### Changed

- **Admin routes**: Path prefix from `admin_route_prefix` via `routes.yaml` (index URL ends with `/`).
- **Security posture**: Documented bundled admin auth; demo uses `allow_unauthenticated: true` (demo-only).
- **GitHub About (REQ-DOCS-018)**: Description, Packagist website, and topics set on the repository.
- **Coverage**: PHP line coverage badge refreshed to **99.45%**.

## [1.0.8] - 2026-07-24

### Added

- **Tooling (REQ-CS-005)**: `nowo-tech/phpstan-frankenphp` in `require-dev` with `ruleset-classic` + `ruleset-worker` in `phpstan.neon.dist`.
- **Documentation (REQ-DOCS-017)**: FrankenPHP Friendly Worker Mode banner and canonical claim in root `README.md` (`docs/images/frankenphp-friendly.png`).

### Changed

- **Static analysis**: Form/service PHPDoc generics for Symfony `AbstractType` / `FormInterface` / `FormBuilderInterface` (`TData`); removed prior `ignoreErrors` for missing generics.
- **Demo (Symfony 8)**: FrankenPHP image bumped to PHP **8.5**; `.env.example` comments per variable; `.gitignore` ignores `/.pnpm-store` (REQ-GITIGNORE-003); `make up` removes stray `.env.dev`; demo README rewritten for Contact Form (was Icon Selector copy-paste).
- **Documentation**: `DEMO-FRANKENPHP.md` PHP version table aligned to 8.5; README worker-mode wording matches `FRANKENPHP_MODE=worker`.

### Removed

- **Docs assets**: Unused Icon Selector screenshots (`docs/images/demo-grid.png`, `demo-tom-select.png`).

## [1.0.7] - 2026-07-22

### Added

- **Demo (Symfony 8)**: `FRANKENPHP_MODE` (`worker` default, or `classic`) via `.env` / Compose; dedicated `docker/entrypoint.sh` (`REQ-DEMO-010`).

### Changed

- **Documentation**: `DEMO-FRANKENPHP.md` documents classic vs worker switching and aligns with the demo default (worker).
- **Code style**: Applied pending Rector rules (`readonly` services, stricter type checks, test `self::` cleanup).
- **Static analysis**: Cleared PHPStan level 8 (options typing, Doctrine EM helpers in integration tests, and related assertions).
- **Dependencies (lock)**: Bumped `doctrine/doctrine-bundle` in the root and demo locks.

## [1.0.6] - 2026-07-22

### Fixed

- **Twig**: Public form render uses `@NowoContactFormBundle/...` (aligned with admin controllers and `TwigPathsPass` namespace).
- **TwigPathsPass**: Prepends `templates/bundles/NowoContactFormBundle` when present so app overrides win; resolves Twig loader aliases and falls back to `twig.loader.filesystem`.

### Changed

- **Dependencies (lock)**: Bumped `doctrine/dbal` and `friendsofphp/php-cs-fixer` in root and demo locks.

## [1.0.5] - 2026-07-20

### Fixed

- **Tests / doctrine-bundle 3.x**: Integration `TestKernel` no longer sets removed ORM options `auto_generate_proxy_classes` / `enable_lazy_ghost_objects` (breaks Symfony 7.4/8 + doctrine-bundle 3.x in CI).

## [1.0.4] - 2026-07-20

### Changed

- **Demos**: Removed `demo/symfony7`; FrankenPHP demo is Symfony 8 only (`demo/symfony8`, port 8021).
- **Makefile**: Compose commands use `docker compose` (Compose V2 plugin) instead of `docker-compose` (root and `demo/symfony8`).

### Fixed

- **CI (Symfony 8.x)**: Matrix installs `doctrine/doctrine-bundle` `^3.1` on Symfony 8 (2.x only supports Symfony 6/7; SF8 support starts at 3.1), updates `doctrine/*` with Symfony packages, and keeps security/csrf/var-exporter in `require-dev` via `composer require --dev`.
- **CI matrix**: Dropped Symfony 7.0 cells (bundle requires `^7.4 || ^8.0`); coverage job uses Symfony 7.4.
- **`composer.json`**: `symfony/security-core` allowlist includes `^8.0`.
- **Demo (Symfony 8)**: Migration `Version20250620130000` is a no-op — `select_options` is already created in the initial schema, so fresh `make up` no longer fails on duplicate column.
- **Demo Makefile**: Healthcheck wait loop no longer exits early; `release-verify` prefers `PORT` from `.env` over `.env.example`.

## [1.0.3] - 2026-07-20

### Added

- **Tests**: Unit coverage for `ContactFormSubmissionRateLimiter` (limit, interval reset, null cache, missing client IP).
- **Contributor Covenant** [`CODE_OF_CONDUCT.md`](../CODE_OF_CONDUCT.md).
- **REQ-GIT-001 tooling**: `.scripts/check-no-cursor-coauthor.sh`, `.scripts/strip-cursor-coauthor-from-history.sh`, `.githooks/commit-msg`, Cursor rule `.cursor/rules/01-git-commits.mdc`, and [`docs/GITHUB_CI.md`](GITHUB_CI.md).
- **CI**: `git-hygiene` job that audits full history for Cursor co-author trailers.
- **Makefile**: `check-no-cursor-coauthor`, `setup-hooks`, and `strip-cursor-coauthor-from-history`; `release-check` depends on the co-author check.

### Changed

- **Documentation**: `README`, `CONTRIBUTING`, and `RELEASE` document Code of Conduct, git hooks, and the post-tag co-author re-check before push.

## [1.0.2] - 2026-07-13

### Fixed

- **CI (PHP 8.4 / 8.5)**: CI matrix installs `symfony/var-exporter` (required by Doctrine ORM 3 lazy ghost proxies in integration tests).

### Changed

- **Documentation**: `CONFIGURATION.md` documents rate limiting, CSRF, and remaining bundle options; `SECURITY.md` and `RELEASE.md` aligned with host-app CSRF setup and `master` branch workflow.

## [1.0.1] - 2026-07-13

### Fixed

- **CI / Symfony 7.0**: Unit tests no longer fail when the Form component is bootstrapped without the CSRF extension; public forms rely on host `framework.form.csrf_protection` configuration instead of hardcoded builder options.
- **DI**: `ContactFormSubmissionRateLimiter` is registered only via the bundle extension (excluded from autodiscovery).
- **CI**: Matrix installs `symfony/security-bundle` and `symfony/security-csrf` for CSRF-enabled form tests.

## [1.0.0] - 2026-07-13

First stable release of **Contact Form Bundle** (`nowo-tech/contact-form-bundle`).

### Added

- **Admin CRUD** for contact forms, customizable fields (wizard on Symfony 8.1+), and submissions with translation tabs.
- **Public form** at `/contact/{slug}` with PRG flow, optional CSRF, rate limiting, and flash success message.
- **Field types**: text, email, phone (`ContactPhoneType`, optional `nowo-tech/phone-input-bundle`), textarea, select, rich text, and file upload (via `ContactFormFileUploadHandlerInterface`).
- **Multilingual** copy via `ContactFormTranslation` / `ContactFormFieldTranslation` entities.
- **GDPR**: consent checkbox, privacy policy link, IP anonymization (`IpAnonymizer`), per-form retention days, and `nowo:contact-form:cleanup-submissions` CLI.
- **Client association**: optional link to a host client entity (`ClientResolverInterface`, `SecurityClientResolver`) or anonymous submissions.
- **Notifications**: `ContactSubmissionNotifierInterface`, Symfony Mailer implementation, `ContactSubmissionCreatedEvent`, and null notifier fallback.
- **Services**: `ContactSubmissionProcessor`, `DynamicContactFormBuilder`, `ContactFormSubmissionValueNormalizer`, `ContactFormRichTextSanitizer`, `SubmissionRetentionCleanupService`.
- **Twig**: admin and public templates; `TwigPathsPass` so app overrides in `templates/bundles/NowoContactFormBundle/` take precedence.
- **Translations**: `NowoContactFormBundle` domain (en, es, de, fr, it, nl, pt).
- **Demos**: Symfony 7 and 8 FrankenPHP demos with seed command, composite notifiers, and HTTP smoke (`make -C demo release-verify`).
- **Tests**: PHPUnit unit and integration suites with **99.78%** line coverage; SQLite integration kernel with CSRF-ready security stack.
- **Tooling**: PHP-CS-Fixer, PHPStan, Rector, Scrutinizer config, `make release-check`, CI matrix (Symfony 7.4 / 8.0 / 8.1).
- **Documentation**: installation, configuration, usage, upgrading, security, FrankenPHP demos, spec-driven development overview.
- **Symfony Flex recipe** under `.symfony/recipe/nowo-tech/contact-form-bundle/1.0/`.

### Fixed

- **Documentation / GitHub**: `docs/SECURITY.md`, `.github/SECURITY.md`, issue templates, and `CODEOWNERS` aligned with ContactFormBundle (removed IconSelectorBundle copy-paste).
- **Demos**: `release-verify` runs `update-bundle`; Symfony 7 demo registers `DoctrineMigrationsBundle`; healthchecks accept HTTP 2xx/3xx.

### Changed

- **README**: badges, Symfony 7.4 | 8.0 | 8.1+ compatibility label, coverage badge.
- **`docs/DEMO-FRANKENPHP.md`**, **`docs/INSTALLATION.md`**, **`docs/USAGE.md`**: aligned with contact-form install, schema, and admin security guidance.
- **`.scrutinizer.yml`**: PHP/coverage checks only (no missing frontend test step); **`docs/RELEASE.md`** updated accordingly.
