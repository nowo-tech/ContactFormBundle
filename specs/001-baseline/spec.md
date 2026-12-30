# Feature Specification: ContactFormBundle baseline (100% code coverage)

**Feature Branch**: `001-baseline`  
**Status**: Active  

**Package**: `nowo-tech/contact-form-bundle`  
**Configuration root**: `nowo_contact_form`  
**Code inventory**: [`code-inventory.md`](code-inventory.md)  
**Integrator specification**: [`docs/SPEC-DRIVEN-DEVELOPMENT.md`](../../docs/SPEC-DRIVEN-DEVELOPMENT.md) (integrator docs: [installation](../../docs/INSTALLATION.md), [configuration](../../docs/CONFIGURATION.md), [usage](../../docs/USAGE.md))

---

## Summary

Multilingual **dynamic contact forms**: admin CRUD for forms/fields with translation tabs, public submission with rate limiting and GDPR IP anonymization, phone/rich-text/file field support, notifications, retention cleanup CLI.

---

## User Scenarios

### US-01 — Admin form builder (P1)

**Given** admin routes enabled, **When** integrator creates a form via wizard steps, **Then** `ContactFormFieldFlowType` persists `ContactForm` + `ContactFormField` with translations.

### US-02 — Public submission (P1)

**Given** a published form slug, **When** visitor submits, **Then** `ContactSubmissionProcessor` validates, rate-limits, normalizes values, fires `ContactSubmissionCreatedEvent`, and notifies via `ContactSubmissionNotifierInterface`.

### US-03 — Dynamic field rendering (P1)

**Given** stored field definitions, **When** public page loads, **Then** `DynamicContactFormBuilder` builds Symfony form with `ContactPhoneType`, select sync, and sanitizer for rich text.

### US-04 — Retention & cleanup (P2)

**Given** retention policy in config, **When** `nowo:contact-form:cleanup-expired-submissions` runs, **Then** `SubmissionRetentionCleanupService` deletes expired submissions.

### US-05 — Multi-client routing (P2)

**Given** multi-tenant setup, **When** request arrives, **Then** `SecurityClientResolver` / `ClientLabelResolver` resolve client context for labels and access.

---

## Requirements

### Bundle & config

- **FR-BUNDLE-001**: `NowoContactFormBundle` alias `nowo_contact_form`.
- **FR-CFG-001**: `Configuration` — admin, public routes, retention, rate limit, notifications, phone widgets.
- **FR-CFG-002**: `NowoContactFormExtension`, `TwigPathsPass`.
- **FR-CFG-003**: `ContactFormOptionalServicesPass` wires services that depend on other bundles (clock, mailer) on the merged container.
- **FR-CFG-004**: `TablePrefixListener` prepends `doctrine.table_prefix` to the bundle entity tables.
- **FR-SEC-001**: Admin access checker interface + configurable/allow-all implementations; `ContactFormSecurityPass`; `ContactFormAdminAccessSubscriber` enforces roles on admin CRUD (demo may use allow-all).
- **FR-SEC-002**: `SafeRelativePath` keeps redirects and links same-origin (CWE-601).
- **FR-SEC-003**: `client_reference` is an identity key: `ContactFormExactKeyColumns` + `ClientReferenceCollationListener` give it an exact-match collation on MySQL / MariaDB (REQ-SEC-006).

### Entities & repositories

- **FR-ORM-001**: Forms, fields, translations, submissions, submission values.
- **FR-ORM-002**: Six repositories with scoped queries.

### Enums & events

- **FR-ENUM-001**: `ContactFieldType`, `ContactPhoneWidget`.
- **FR-EVT-001**: `ContactSubmissionCreatedEvent`, `ContactFormAdminLocaleSubscriber`.

### Controllers

- **FR-CTRL-001**: Admin CRUD for forms, fields, submissions; public + legacy public controllers.

### Forms

- **FR-FORM-001**: Form/field types, wizard steps, translation types, `ContactPhoneType`.
- **FR-FORM-002**: `ContactFormFieldWizardStepTrait` shared step logic; `ContactFormFieldStepDataInterface` (the flow hands the field to its `inherit_data` steps).

### Services

- **FR-SVC-001**: Submission processor, dynamic builder, value normalizer, rate limiter, sanitizer.
- **FR-SVC-002**: Client resolver interface + security implementation, label resolver; since 1.7 the submission stores a `ClientReference` (id + label) from `ClientReferenceResolverInterface` (default `ObjectClientReferenceResolver`).
- **FR-SVC-003**: Phone prefix/options resolvers, availability, `ContactPhoneValue`.
- **FR-SVC-004**: Select options synchronizer, `NullContactFormFileUploadHandler`; the 1.x `ContactFormFileUploadHandlerInterface` is removed in 2.0; since 1.8 the framework-free `ContactFormFileUploaderInterface` port with `UploadedContactFile` / `ContactFormFileTarget` value objects.
- **FR-SVC-005**: `IpAnonymizer`, `SubmissionRetentionCleanupService`.
- **FR-SVC-006**: `ContactFormEnabledLocales` (admin content locales, `en` fallback).
- **FR-SVC-007**: `ContactSubmissionRecorderInterface` records a submission from plain values without a Symfony form or request (throws `ContactFormNotFoundException` for an unknown slug).

### Notifications

- **FR-NOT-001**: Notifier interface, mailer + null implementations, notification DTO.

### Phone

- **FR-PHONE-001**: `ContactFormFieldPhoneOptions` value object.

### CLI

- **FR-CLI-001**: `CleanupExpiredSubmissionsCommand`.
- **FR-CLI-002**: `BackfillClientReferenceCommand` backfills the client reference of existing rows when the client reference mode is switched (2.0).

### Twig & views

- **FR-TWIG-001**: `ContactFormAdminTwigExtension`.
- **FR-TWIG-002**: Admin and public Twig templates.
- **FR-CONSENT-001** (2.1, CF-LEGAL): legal links of the public consent per request locale, all opt-in (`consent.*`; defaults render the 2.0 output byte-for-byte). Privacy: `consent.privacy_route` > `ContactFormTranslation::privacyPolicyUrl` > `ContactForm::privacyPolicyUrl`; terms: `consent.terms_route` > `ContactFormTranslation::termsUrl`. Stored URLs http(s) only; generated URLs http(s) or same-origin, else `ContactFormConsentConfigurationException`; unknown routes fail `cache:warmup` and the page.
- **FR-CONSENT-002** (2.1): `consent.label_key` renders one consent sentence: the translated text is escaped, then `%privacy_url%` / `%terms_url%` become kit-built `<a target="_blank" rel="noopener">` links (attribute-escaped URL, escaped text). No `|raw` of operator or translator text.
- **FR-TWIG-003**: CSP — inline `<script>`/`<style>` in bundle templates emit `nonce` from request attribute `csp_nonce` when set; no inline event handlers and no `confirm()` (deletes use the UiKit confirm `<dialog>`); enforced by `InlineBlocksDeclareNonceTest` and the page contract test.
- **FR-UI-001**: UiKit page contract (REQ-UI-003) — admin pages extend the UiKit list / form / wizard / show scaffolds with view models built by `Ui\ContactFormPageFactory`; the public form is a unique page on the guest layout; `Ui\ContactFormPages` resolves `web_ui.layout_template` / `public_layout_template` (null = `nowo_ui_kit.layouts`), `web_ui.templates.<page>` (2.0 removed the 1.x layout bridge `admin/_legacy_layout.html.twig`); `tests/Integration/Contract/PageContractTest.php`.
- **FR-I18N-001**: Seven locale YAML files.
- **FR-I18N-002**: The constraint message of `ContactPhoneType` (`nowo_contact_form.public.phone_number_invalid`) lives in the Symfony `validators` domain (`validators.{en,es,de,fr,it,nl,pt}.yaml`; fix #95), not in the bundle domain, because Symfony translates constraint messages there.

### DI

- **FR-DI-001**: `services.yaml`, routes, default package YAML.

### FrankenPHP worker mode

- **FR-WORKER-001**: Safe under FrankenPHP worker with kernel **not** reset between requests (scenario B): no mutable service state; closed EntityManager recovered via `ContactFormEntityManagerResolver` + `ContactFormEntityManagerSubscriber`; submissions detached after process; public form/field reads use `HINT_REFRESH`; repositories extend `WorkerSafeServiceEntityRepository` so they always use the current manager after `resetManager()`.
- **FR-CONC-001**: Safe under concurrent writes (REQ-RUNTIME-003): every write is one flush (one transaction; the purge one per chunk of 500); a lock conflict on a bundle route answers 409 (configurable 503) with `X-Conflict-Code` `CONFLICT_001` + `Retry-After` when nothing was committed in the request, `CONFLICT_002` without `Retry-After` otherwise (`ContactFormConflictListener`, transaction-doctrine commit ledger); admin unique-key refusals answer a domain 409 (`CONTACT_FORM_DUPLICATE_KEY`); unique violations elsewhere and lost connections are not mapped; the purge command exits 1 with "run the command again". See `docs/CONCURRENCY.md`.

- **FR-CONC-002**: Admin edits carry the row version (REQ-RUNTIME-003 rule 4): `RowVersionField` is the hidden base token of the edit form, `VersionedRowInterface` marks the entity, `RowVersionGuard` compare-and-swaps the version column and `StaleVersionException` reports a page that is no longer current; `ContactFormWrites` guards the bundle's writes through its private entity manager (2.0).
- **FR-PEM-001**: `ContactFormPrivateEntityManagerPass` creates the bundle's private entity manager once the application's Doctrine managers are known (REQ-ARCH-001 rule 6, 2.0).
- **FR-ARCH-001**: `ContactFormRemovedPortsPass` fails the container build on every trace of the upload port removed in 2.0 (`ContactFormFileUploadHandlerInterface`, deprecated since 1.8).
---

## Assumptions

- The host application uses Doctrine ORM, creates the bundle tables and registers UiKitBundle and FormKitBundle.
- The host application protects the admin routes with its own authentication.
- Outgoing mail, rate limiting and file storage depend on what the host application configures.

---

## Success Criteria

- **SC-001**: **142/142** files under `src/` mapped in [`code-inventory.md`](code-inventory.md) (audited 2026-12-14, 2.1).
- **SC-002**: Config matches `docs/CONFIGURATION.md`.
- **SC-003**: QA/CI green.

---

## Explicit non-goals

- Built-in CAPTCHA (app extension).
- Demo trees as stable API.

---

## Validation

`composer qa`, PHPUnit, PHPStan, inventory audit.
