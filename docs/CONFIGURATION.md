# Configuration

Extension alias: `nowo_contact_form`.

| Option | Default | Description |
| --- | --- | --- |
| `client_entity_class` | `null` | Optional FQCN of host client entity for linking submissions |
| `client_label_property` | `email` | Property or getter used as client label in admin |
| `client_user_accessor` | `null` | Method on authenticated user returning the client (e.g. `getClient`) |
| `client_reference_resolver` | `null` | **1.7.** Service id implementing `ClientReferenceResolverInterface`: the client of the public form as an id reference (`ClientReference(id, label)`), for hosts without a client entity. Null = the client entity from `client_entity_class` / `client_user_accessor` |
| `ip_anonymization_salt` | `%kernel.secret%` | Salt for SHA-256 IP hashing (GDPR) |
| `default_retention_days` | `365` | Default retention for new forms (1 to 3650; a form may set 0 = keep forever) |
| `notifications.enabled` | `false` | Enable submission notifications |
| `notifications.service` | `null` | Custom `ContactSubmissionNotifierInterface` service id |
| `notifications.default_recipient` | `null` | Fallback recipient when form has no `notification_email` |
| `notifications.mailer.enabled` | `false` | Use symfony/mailer when installed |
| `notifications.mailer.from` | `noreply@example.com` | Mailer sender |
| `notifications.mailer.subject` | `New contact submission: {form}` | Mailer subject template |
| `web_ui.enabled` | `true` | When `false`, admin CRUD routes respond 404 even if the bundle routes are imported; when `true`, admin routes are guarded by the access checker |
| `web_ui.path_prefix` | `null` (= `/admin/contact-forms`) | URL prefix of the admin routes (lock it with the host `access_control`) |
| `web_ui.layout_template` | `null` | Layout the admin pages extend; `null` = `nowo_ui_kit.layouts.admin` (REQ-UI-003). It must render the UiKit canonical blocks: since 2.0 a 1.x layout without them fails with a `LogicException` (the 1.x bridge was removed) |
| `web_ui.public_layout_template` | `null` | Layout of the public contact form; `null` = `nowo_ui_kit.layouts.guest` |
| `web_ui.templates.<page>` | `{}` | Per-page template overrides (`form_index`, `form_form`, `field_index`, `field_form`, `submission_index`, `submission_show`, `public_form`); unknown ids fail the container compilation. See [Templates](TEMPLATES.md#per-page-overrides) |
| `web_ui.list_page_size` | `20` | Page size for admin form and submission lists |
| `security.access_roles` | `[ROLE_ADMIN]` | Roles allowed for admin CRUD (empty disables bundle-level role checks) |
| `security.access_checker` | `null` | Optional custom service id implementing `ContactFormAccessCheckerInterface` |
| `security.allow_unauthenticated` | `false` | **DEV/DEMO ONLY.** Skip SecurityBundle requirement and admin access subscriber. Never enable in production |
| `phone_prefixes` | ES/US/FR/UK/DE/PT defaults | Dialing prefixes for legacy phone fields (`code => label`) |
| `phone_input.value_format` | `CONCATENATED` | Passed to PhoneInputBundle when installed |
| `phone_input.default_country` | `ES` | Default country ISO for phone fields |
| `phone_input.country_prefix_selector` | `true` | Show prefix selector in PhoneInputBundle |
| `phone_input.show_flag` | `true` | Show flags in PhoneInputBundle selector |
| `file_upload.service` | `null` | Service id that stores files (required for file fields): must implement `ContactFormFileUploaderInterface` (the only upload port since 2.0; anything else fails the container build) |
| `file_upload.max_size` | `5M` | Default max size for file fields (`File` constraint format: bytes, `500k`, `5M`, `2Mi`). `null` = no bundle limit |
| `file_upload.mime_types` | PDF, text, Word/ODT, JPEG/PNG/GIF/WebP | Default allowed MIME types for file fields (wildcards such as `image/*` allowed). `[]` = any type |
| `public_submission_rate_limit.enabled` | `true` | Enable per-IP rate limiting on public POST |
| `public_submission_rate_limit.limit` | `5` | Max submissions per interval |
| `public_submission_rate_limit.interval_seconds` | `60` | Rate-limit window in seconds |
| `public_submission_rate_limit.limiter` | `null` | Optional `symfony/rate-limiter` factory service id (atomic counting; its own limit / interval apply) |
| `public_field_max_length.text` | `255` | Max characters of text / email / URL values |
| `public_field_max_length.textarea` | `10000` | Max characters of textarea values |
| `consent.privacy_route` | `null` | **2.1.** Route name of the privacy policy page, generated for the request locale; wins over the translation and form URLs. Null = the per-locale `ContactFormTranslation::privacyPolicyUrl`, else the form-level URL. See [Consent legal links](#consent-legal-links-per-locale) |
| `consent.terms_route` | `null` | **2.1.** Route name of the terms of use page, generated for the request locale; wins over `ContactFormTranslation::termsUrl`. Null = the translation URL, else no terms link |
| `consent.route_locale_parameter` | `_locale` | **2.1.** Route parameter that receives the request locale. Null = the routes take no locale parameter |
| `consent.label_key` | `null` | **2.1.** Translation key of one consent sentence with `%privacy_url%` and `%terms_url%` placeholders. The text is escaped, then each placeholder becomes a kit-built link. Replaces the translation's consent label and the separate privacy link. Null = the 2.0 label plus the separate link |
| `consent.label_domain` | `messages` | **2.1.** Translation domain of `consent.label_key` |
| `doctrine.table_prefix` | `""` | Prefix prepended to entity table names (`nowo_contact_form`, …). Empty = no prefix |
| `doctrine.entity_manager` | `null` | **1.7.** Doctrine entity manager the bundle entities are mapped on, e.g. a dedicated `contact_form` manager. Mapped on that manager only (also when the default one has `auto_mapping: true` or a default metadata driver: DoctrineBundle 3.4 `auto_discover_entities`, fixed in Unreleased); every read, write, flush and recovery reset of the bundle uses it. Unknown manager = build error. Null (or the default manager's name) = the bundle's private entity manager on the default manager (2.0) |
| `doctrine.private_entity_manager` | `null` | **Deprecated since 2.0, removed in 3.0.** The private entity manager (created on the connection, mapping and event manager of the default manager: same tables, a bundle write never flushes your pending changes, dropped at every request / message / command boundary, replaced when closed) is the only mode unless `doctrine.entity_manager` names a dedicated manager. `true`: accepted, no effect (a deprecation notice; with a dedicated `doctrine.entity_manager` it keeps the 1.13 behaviour, the private manager on it). `false`: container build error (the 1.x host mode was removed). See [UPGRADING](UPGRADING.md#to-200) |
| `doctrine.mapping_type` | `attribute` | **1.9.** Mapping driver of the six bundle entities, registered on `doctrine.entity_manager` (or the default manager): `attribute` (unchanged) or `xml` (`src/Resources/config/doctrine-xml/*.orm.xml`, the same tables, columns, indexes and constraints) for managers that load XML mapping only |
| `conflict_response.status` | `null` | **Unreleased.** Status of a lock-conflict answer on the bundle's routes: 409 (`CONFLICT_001` / `CONFLICT_002`) or 503. Null = transaction-doctrine's `conflict_response` when its bundle is registered, else 409. See [CONCURRENCY](CONCURRENCY.md) |
| `conflict_response.retry_after` | `null` | **Unreleased.** `Retry-After` seconds of a `CONFLICT_001` answer (min 0). Null = transaction-doctrine's value, else 1 |
| `conflict_response.commit_tracking` | `bundle` | **Unreleased.** Which commits make a later conflict `CONFLICT_002` when transaction-doctrine's `commit_detection` is off: `bundle` (the connections of the bundle's entity managers only: `doctrine.entity_manager`, else the default manager and every manager mapping the bundle entities), `all` (every Doctrine connection) or `off`. With `commit_detection` on, transaction-doctrine's ledger is reused and no middleware is added. See [CONCURRENCY](CONCURRENCY.md#host-options) |

## Table of contents

- [Doctrine table prefix](#doctrine-table-prefix)
- [CSRF (public forms)](#csrf-public-forms)
- [Admin Web UI (layout and CSS)](#admin-web-ui-layout-and-css)
- [Admin security](#admin-security)
- [Public submission rate limiting](#public-submission-rate-limiting)
- [File upload limits](#file-upload-limits)
- [Client linking (public submissions)](#client-linking-public-submissions)
- [GDPR retention cleanup](#gdpr-retention-cleanup)
- [FormKit profile (`contact_form`)](#formkit-profile-contact_form)
- [Notifications without symfony/mailer](#notifications-without-symfonymailer)
- [Supported locales](#supported-locales)
- [Consent legal links per locale](#consent-legal-links-per-locale)
  - [Precedence](#precedence)
  - [Rules](#rules)
  - [The consent sentence (`label_key`)](#the-consent-sentence-label_key)
  - [Runtime settings (REQ-RUNTIME-004)](#runtime-settings-req-runtime-004)

## Doctrine table prefix

Optional prefix for all ContactFormBundle entity tables (same pattern as BlogKit / CookieConsent):

```yaml
nowo_contact_form:
    doctrine:
        table_prefix: 'app_'   # yields app_nowo_contact_form, app_nowo_contact_submission, …
```

Leave empty (default) to keep the hardcoded table names from the entities. If you change the prefix after data exists, migrate/rename tables (or regenerate schema) accordingly.

## CSRF (public forms)

The bundle does not force CSRF options on dynamic forms. In the host Symfony application, enable form CSRF protection and install `symfony/security-csrf`:

```yaml
# config/packages/framework.yaml
framework:
    form:
        csrf_protection:
            enabled: true
```

See [Security](SECURITY.md) and [Upgrading](UPGRADING.md#101-2026-07-13).

## Admin Web UI (layout and CSS)

The admin pages and the public contact form follow the UiKit page contract (REQ-UI-003): they extend UiKit page
scaffolds (list, form, wizard, show) and the UiKit layouts, so the host themes them **once** for every Nowo bundle —
layouts, CSS stack, row-action display, theme slots and tokens all live under `nowo_ui_kit`. The bundle ships no layout
and loads no CSS framework. Page → scaffold map and data blocks: [Templates](TEMPLATES.md).

```yaml
# config/packages/nowo_ui_kit.yaml — once per application
nowo_ui_kit:
    css_framework: bootstrap5          # bootstrap5 | bootstrap4 | tailwind | foundation | tabler | custom | none
    icon_set: bootstrap-icons
    row_actions_display: icon          # icon | text | icon_text
    layouts:
        admin: 'layouts/admin.html.twig'   # host layout or bridge rendering the UiKit canonical blocks
        guest: 'layouts/guest.html.twig'   # public pages (the contact form)
```

```twig
{# templates/layouts/admin.html.twig — one-file bridge onto the project layout #}
{% extends 'base.html.twig' %}
{% use '@NowoUiKit/layout/_bridge.html.twig' %}
{% block title %}{{ block('nowo_ui_bridge_title') }}{% endblock %}
{% block stylesheets %}{{ parent() }}{{ block('nowo_ui_bridge_assets') }}{% endblock %}
{% block body %}{{ block('nowo_ui_bridge_body') }}{% endblock %}
{% block javascripts %}{{ parent() }}{{ include(nowo_ui_partial('scripts')) }}{{ block('nowo_ui_bridge_end') }}{% endblock %}
```

Choosing the CSS stack (no template copy needed — markup comes from UiKit theme slots):

| Stack | `nowo_ui_kit` | Form theme (`twig.form_themes`) |
| --- | --- | --- |
| Bootstrap 5 | `css_framework: bootstrap5`, `icon_set: bootstrap-icons` | `bootstrap_5_layout.html.twig` |
| Tailwind | `css_framework: tailwind`, `icon_set: svg_inline` | `tailwind_2_layout.html.twig` or your own |
| Foundation | `css_framework: foundation` | `foundation_6_layout.html.twig` |
| Own design system | `css_framework: custom` (semantic `nowo-ui-*` classes + `theme.classes` map) | your own theme |

Per-bundle exceptions go under `nowo_ui_kit.theme.bundles.NowoContactFormBundle` (classes, attributes, partials,
tokens). Bundle-specific settings stay here:

```yaml
nowo_contact_form:
    web_ui:
        path_prefix: '/admin/contact-forms'
        layout_template: null          # null = nowo_ui_kit.layouts.admin; or a layout of your own for these pages only
        public_layout_template: null   # null = nowo_ui_kit.layouts.guest
        list_page_size: 20
        # templates: { submission_show: 'admin/contact/submission.html.twig' }   # extends @!NowoContactFormBundle/...
```

The public form theme of `ContactPhoneType` (`@NowoContactFormBundle/form/contact_phone.html.twig`, applied by the page)
wraps the prefix select and the number in `.nowo-contact-form-phone` (`role="group"`); lay them out in your CSS (e.g.
`display: flex; gap: .5rem`).

## Admin security

```yaml
nowo_contact_form:
    security:
        access_roles: [ROLE_ADMIN]
        # access_checker: App\Security\ContactFormAccessChecker
        allow_unauthenticated: false
```

Also lock the path in the host firewall:

```yaml
# config/packages/security.yaml
security:
    access_control:
        - { path: ^/admin/contact-forms, roles: ROLE_ADMIN }   # web_ui.path_prefix
```

`allow_unauthenticated: true` is for demos/CI only. Production must keep it `false` and require `symfony/security-bundle`.

## Public submission rate limiting

When `public_submission_rate_limit.enabled` is `true` (default) and the app provides `cache.app` (FrameworkBundle always does), submission attempts — every POST, valid or not (since 1.6) — are limited per client IP and form slug. Exceeding the limit returns HTTP 429. Set `enabled: false` or `limit: 0` to disable.

The `cache.app` counter is not atomic under concurrent requests. For strict counting, configure a
`symfony/rate-limiter` limiter (with a lock store) and point the bundle at its factory:

```yaml
framework:
    rate_limiter:
        contact_form:
            policy: fixed_window
            limit: 5
            interval: '1 minute'
nowo_contact_form:
    public_submission_rate_limit:
        limiter: limiter.contact_form
```

## File upload limits

Every `file` field gets a Symfony `File` constraint. Defaults come from `file_upload`:

```yaml
nowo_contact_form:
    file_upload:
        service: App\ContactForm\ContactAttachmentUploader   # ContactFormFileUploaderInterface (USAGE "File uploads")
        max_size: 5M          # null = no bundle limit (PHP upload_max_filesize still applies)
        mime_types:           # [] = any type; detected from content, not from the extension
            - application/pdf
            - text/plain
            - application/msword
            - application/vnd.openxmlformats-officedocument.wordprocessingml.document
            - application/vnd.oasis.opendocument.text
            - image/jpeg
            - image/png
            - image/gif
            - image/webp
```

SVG and HTML are not allowed by default (they can carry scripts). A single field can override the defaults through its
`options` map (`ContactFormField::setOptions()`):

```php
$field->setOptions(['max_size' => '10M', 'mime_types' => ['application/pdf']]);
// ['max_size' => null, 'mime_types' => []] removes both limits for that field
```

## Client linking (public submissions)

When a visitor is authenticated and `client_entity_class` is set:

- If the security user **is** the client entity, the submission is linked automatically.
- If the user exposes the client via a method (e.g. `getClient()`), set `client_user_accessor: getClient`.

Anonymous visitors remain anonymous (`client_reference` and `client_label` null).

What is stored for a linked client:

- `client_label`: the `client_label_property` value read with Symfony PropertyAccess — a getter (`getEmail()`),
  isser, hasser or a method with the same name first, then a **public** property. A private or protected property is
  never read directly. When nothing readable gives a non-empty string, the client id is used, then `client`.
  Name a non-sensitive field: the label is shown in the admin and mailed to the notification recipient (paths such as
  `profile.email` and `__get()` are followed too).
- `client_reference`: the value of `getId()` as a string, for integer, string and `Stringable` ids (UUID, ULID…) of up
  to 64 characters, exactly as given. Any other id is not stored: `client_reference` stays null, the submission is
  linked by `client_label` only and a warning is logged (`logger` service). 2.0 removed the INTEGER `client_id` column
  (deprecated since 1.7): see [UPGRADING](UPGRADING.md#before-you-upgrade) for the backfill.

## GDPR retention cleanup

Schedule the console command (e.g. daily cron):

```bash
php bin/console nowo:contact-form:cleanup-submissions
php bin/console nowo:contact-form:cleanup-submissions --dry-run
```

Each form's `retention_days` (0 to 3650) defines when its submissions are eligible for deletion; `0` keeps them forever (the cleanup skips the form).

The command deletes in chunks of 500, one transaction each. When a chunk meets a lock conflict it exits with code 1 and
"Run the command again": that chunk is unchanged, the chunks before it stay deleted ([CONCURRENCY](CONCURRENCY.md)).

## FormKit profile (`contact_form`)

Admin form types use `#[FormKitConfig('contact_form')]`. Public fields from
`DynamicContactFormBuilder` use the same profile with form name `public_contact`
(so `by_form.public_contact` overrides work). When the host has not defined `profiles.contact_form`, the bundle
prepends a framework-neutral seed (since 1.6): `defaults.attr.class: nowo-ui-input`, no row classes, and
`convention_requires_translation: true` (the `{form}.{field}.placeholder` / `.help` convention keys apply only where the
catalogue has them, so no raw keys reach the page). Framework classes come from the host form theme
(`twig.form_themes`). Override in the host:

```yaml
# config/packages/nowo_form_kit.yaml
nowo_form_kit:
    profiles:
        contact_form:
            defaults:
                attr: {}
                row_attr:
                    class: mb-5
```

## Notifications without symfony/mailer

Three integration options:

1. **Custom notifier service** — implement `ContactSubmissionNotifierInterface` and set `notifications.service`.
2. **Event subscriber** — listen to `ContactSubmissionCreatedEvent`.
3. **Mailer** — enable `notifications.mailer.enabled` when `symfony/mailer` is installed.

Per-form override: set `notification_email` on the contact form in admin (falls back to `notifications.default_recipient`).

## Supported locales

The bundle ships the `NowoContactFormBundle` translation domain in **English (`en`), Spanish (`es`), French (`fr`), German (`de`), Italian (`it`), Portuguese (`pt`) and Dutch (`nl`)** (`src/Resources/translations/NowoContactFormBundle.<locale>.yaml`, identical key sets checked by `make validate-translations`). Public forms use the `{_locale}` route segment; the translation tabs list `framework.enabled_locales` (`en` when none), and the interface language of the admin follows the session locale set by `nowo_contact_form_admin_switch_locale` (link it from your layout's locale switcher, see [Templates](TEMPLATES.md#admin-interface-language)). Override any message from the application's `translations/NowoContactFormBundle.<locale>.yaml`.

## Consent legal links per locale

**2.1 (CF-LEGAL).** Every option is opt-in: with none set and no translation URL stored, the public consent renders
byte-for-byte what 2.0 rendered (one privacy link under the checkbox, from the form-level URL).

```yaml
# config/packages/nowo_contact_form.yaml
nowo_contact_form:
    consent:
        privacy_route: legal_privacy          # e.g. /{_locale}/privacy
        terms_route: legal_terms              # e.g. /{_locale}/terms
        route_locale_parameter: _locale       # default; null for routes without a locale
        label_key: site.contact.consent_label # in label_domain (default messages)
```

```yaml
# translations/messages.es.yaml
site:
    contact:
        consent_label: 'Acepto el tratamiento de mis datos. He leído la %privacy_url% y los %terms_url%.'
```

### Precedence

The first source that gives a URL wins:

| Link | 1st | 2nd | 3rd |
| --- | --- | --- | --- |
| Privacy policy | `consent.privacy_route` | `ContactFormTranslation::privacyPolicyUrl` | `ContactForm::privacyPolicyUrl` |
| Terms of use | `consent.terms_route` | `ContactFormTranslation::termsUrl` | none |

Why the route comes first: when the host owns its legal pages as routes, those pages are the legal source for the whole
site, and a URL stored on one form by an operator must not override them or go stale against them. The translation URL
is the per-locale operator choice and comes before the single form-level URL, which stays the fallback (unchanged since
1.6). The translation used is the one of the request locale, or the fallback translation (`en`, then the first one), as
for the rest of the page; the route URL always uses the request locale.

### Rules

- **Locale.** The kit passes the request locale as `route_locale_parameter` (default `_locale`) and no other parameter.
- **Unknown route, or a route that needs other parameters**: a configuration error.
  `ContactFormConsentConfigurationException` is thrown when the consent is rendered (the page answers 500), and
  `cache:warmup` (an optional cache warmer, part of every `cache:clear` / deploy warmup) fails first. The container build
  only checks the option formats (a route name, a parameter name), because routes are loaded after it.
- **Mandatory parameters.** The warmup also fails for a route whose path or host has another variable without a default
  (for example `/{_locale}/legal/{slug}`), since the kit cannot fill it and the page would answer 500. Give the variable a
  default in the route, or use a route that takes only the locale. With `route_locale_parameter: null` the route may
  have no mandatory variable at all.
- **A route without the locale parameter in its path or host** fails `cache:warmup` (set `route_locale_parameter: null`
  for such routes). Without the warmup, the router adds the locale as a query string (`/privacy?_locale=es`).
- **A locale the route's requirements refuse** (for example `_locale: es|en` and a `/fr/contact/...` request): no link
  from the route for that locale, so the translation URL, then the form URL, apply. A router with
  `strict_requirements: false` answers an empty URL and is treated the same way; with `strict_requirements: null` (the
  usual production setting) the router skips the requirement check and the generated URL is used.
- **URL check.** A generated URL must be `http://` / `https://` without whitespace, control characters, quotes, angle
  brackets or backslashes, or a same-origin path (one leading `/`, no `//`, no `..` segment). Anything else (for example
  `javascript:`) is never linked: `ContactFormConsentConfigurationException`. Stored URLs (translation and form) are
  validated as http(s) when saved in the admin; a stored value without an http(s) scheme counts as unset.

### The consent sentence (`label_key`)

- The translation of `label_key` is **escaped as text**: any markup in it (or in the host's translation files) is shown,
  never parsed. Do not put `<a href="%privacy_url%">` in it: write the placeholders where the links go.
- Each placeholder is then replaced, in one pass, by a kit-built link
  `<a href="…" target="_blank" rel="noopener">…</a>` (the same `target` and `rel` as the 2.0 separate link). The URL is
  attribute-escaped and the link text escaped. A placeholder without a URL becomes its link text, without a link.
- Link texts: privacy = the translation's `privacyPolicyText` when that translation is the request locale's, else
  `nowo_contact_form.public.privacy_link_text`; terms = `nowo_contact_form.public.terms_link_text` (domain
  `NowoContactFormBundle`, 7 locales; override them in `translations/NowoContactFormBundle.<locale>.yaml`).
- With `label_key` set, the sentence replaces the operator's per-translation consent label
  (`ContactFormTranslation::consentLabel`) and the separate privacy link under the checkbox is not rendered.

### Runtime settings (REQ-RUNTIME-004)

The five `consent.*` options are **env-only** (compile time): they name routes, a route parameter, a translation key and
a domain, i.e. they wire the page, and a stored value must not be able to point the consent at another page. The
per-locale URLs are operator data (`ContactFormTranslation`), edited in the admin. They are not settings.

