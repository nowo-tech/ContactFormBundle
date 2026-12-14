# Usage

## Table of contents

- [Admin](#admin)
  - [Secure admin routes](#secure-admin-routes)
- [Public form](#public-form)
  - [Legal links in the consent (2.1)](#legal-links-in-the-consent-21)
- [File uploads](#file-uploads)
- [Custom notification (Slack, API, etc.)](#custom-notification-slack-api-etc)
- [Mailer notifications](#mailer-notifications)
- [Overrides](#overrides)
- [Events](#events)
- [Using it from a DDD / hexagonal host](#using-it-from-a-ddd--hexagonal-host)
  - [Standard Symfony host (default)](#standard-symfony-host-default)
  - [DDD / hexagonal host (opt-in)](#ddd--hexagonal-host-opt-in)

## Admin

- `/admin/contact-forms/` — list and CRUD form definitions (trailing slash)
- `/admin/contact-forms/{id}/fields` — manage customizable fields
- `/admin/contact-forms/{id}/submissions` — view and delete submissions

### Secure admin routes

Admin CRUD is protected by the bundle access checker (`security.access_roles`, default `ROLE_ADMIN`) **and** should be locked by the host firewall:

```yaml
# config/packages/nowo_contact_form.yaml
nowo_contact_form:
    security:
        access_roles: [ROLE_ADMIN]
        allow_unauthenticated: false

# config/packages/security.yaml
security:
    access_control:
        - { path: ^/admin/contact-forms, roles: ROLE_ADMIN }
```

The admin pages and the public form render on the UiKit page contract: point `nowo_ui_kit.layouts.admin` /
`.guest` at your project layout (or a one-file bridge) once and every page uses your chrome and CSS stack — no
template copy (see [Configuration](CONFIGURATION.md#admin-web-ui-layout-and-css) and [Templates](TEMPLATES.md)).
Deletes (forms, fields, submissions) go through the UiKit confirm dialog (POST + CSRF).

## Public form

Visitors submit at `/{_locale}/contact/{slug}` (`/contact/{slug}` redirects there). The page renders on the UiKit guest
layout (`web_ui.public_layout_template`, null = `nowo_ui_kit.layouts.guest`); the success message is a flash shown by
the layout. Authenticated users are linked to the configured client entity when applicable.

### Legal links in the consent (2.1)

By default the consent checkbox shows the form's privacy link below it (one URL per form). For a site whose legal pages
are per-locale routes, and a consent sentence with both the privacy policy and the terms of use:

```yaml
# config/packages/nowo_contact_form.yaml
nowo_contact_form:
    consent:
        privacy_route: legal_privacy
        terms_route: legal_terms
        label_key: site.contact.consent_label
```

```yaml
# translations/messages.en.yaml
site:
    contact:
        consent_label: 'I agree to the processing of my data. I have read the %privacy_url% and the %terms_url%.'
```

`/es/contact/support` then renders `… He leído la <a href="/es/privacy" target="_blank" rel="noopener">política de
privacidad</a> y los <a href="/es/terms" …>términos de uso</a>.` The sentence is plain text with placeholders: it is
escaped, and only the kit-built links are markup (see [CONFIGURATION](CONFIGURATION.md#consent-legal-links-per-locale)
for the precedence route > translation URL > form URL, the link texts and the failure modes).

Without routes, an operator sets per-locale URLs in the admin (form edit page, translation tabs: "Privacy policy URL
(this language)" and "Terms of use URL (this language)"); the form-level privacy URL stays the fallback.

A host that embeds the form in its own page renders the kit partial, which carries the label and the separate link:

```twig
{{ include('@NowoContactFormBundle/public/_form_fields.html.twig', {
    form: form, contactForm: contactForm, translation: translation,
}, with_context: false) }}
```

The separate link comes from the Twig function `nowo_contact_form_privacy_link(contactForm, translation, locale = null)`
(`{href, text}` or null; the locale defaults to the current request's).

## File uploads

`file` fields need a host service that stores the validated file. Since 1.8 implement
`Nowo\ContactFormBundle\Upload\ContactFormFileUploaderInterface` (framework-free: no `UploadedFile`, no entity):

```php
use Nowo\ContactFormBundle\Upload\ContactFormFileTarget;
use Nowo\ContactFormBundle\Upload\ContactFormFileUploaderInterface;
use Nowo\ContactFormBundle\Upload\UploadedContactFile;

final class ContactAttachmentUploader implements ContactFormFileUploaderInterface
{
    public function __construct(private string $directory) {}

    public function store(UploadedContactFile $file, ContactFormFileTarget $target): string
    {
        // Never build the name from $file->getClientName() (untrusted).
        $name = bin2hex(random_bytes(16)) . '.bin';
        $file->moveTo($this->directory . '/' . $target->formSlug, $name);   // or read $file->openStream()

        return $target->formSlug . '/' . $name;   // stored as the submission value
    }
}
```

```yaml
nowo_contact_form:
    file_upload:
        service: App\ContactForm\ContactAttachmentUploader
```

- `UploadedContactFile` gives `openStream()`, `moveTo($directory, $name)` (only the last path segment of `$name` is
  used; for a real upload it is `UploadedFile::move()`), `getClientName()` (untrusted), `getClientExtension()`,
  `getSize()` and `getMimeType()` — the type **detected on the server** from the content, the one the MIME allowlist
  checked. It keeps its values outside its properties, so dumps, `var_export()` and `(array)` casts show no temporary
  path or client name; it cannot be cloned or serialized.
- `ContactFormFileTarget` carries `formId`, `formSlug`, `fieldId`, `fieldName`, `locale` and the field's `fieldOptions`.
- Validation is unchanged and, on the public form, runs before your service: `file_upload.max_size` / `mime_types` and the per-field
  `max_size` / `mime_types` options ([CONFIGURATION](CONFIGURATION.md#file-upload-limits)). A file the form rejects
  never reaches it. `ContactSubmissionRecorderInterface::record()` does not validate values as files: validate them
  yourself before recording.
- You may also alias or decorate `ContactFormFileUploaderInterface` in your services: the bundle uses your service.
- `ContactFormFileUploaderInterface` is the only upload port since 2.0: the 1.x `ContactFormFileUploadHandlerInterface`
  (deprecated since 1.8) was removed, and a service still tied to it (implementing it, aliasing or decorating its id)
  fails the container build (see [UPGRADING](UPGRADING.md#removed)).

## Custom notification (Slack, API, etc.)

```php
use Nowo\ContactFormBundle\Notification\ContactSubmissionNotifierInterface;
use Nowo\ContactFormBundle\Notification\ContactSubmissionNotification;

final class SlackContactSubmissionNotifier implements ContactSubmissionNotifierInterface
{
    public function notify(ContactSubmissionNotification $notification): void
    {
        // Send to Slack or any channel
    }
}
```

```yaml
# config/services.yaml
services:
    App\Notification\SlackContactSubmissionNotifier: ~

# config/packages/nowo_contact_form.yaml
nowo_contact_form:
    notifications:
        enabled: true
        service: App\Notification\SlackContactSubmissionNotifier
```

Since 1.8 the notification carries scalars for everything a notifier needs: `getSubmissionId()`, `getLocale()`,
`getClientReference()`, `getClientLabel()`, `isAnonymous()`, `getCreatedAt()`, `getFormName()`, `getFormSlug()`,
`getFieldValues()`, `getNotificationRecipient()`. `getSubmission()` (the entity, deprecated since 1.8) was removed in 2.0.

Alternatively, subscribe to `Nowo\ContactFormBundle\Event\ContactSubmissionCreatedEvent`.

## Mailer notifications

```bash
composer require symfony/mailer
```

```yaml
nowo_contact_form:
    notifications:
        enabled: true
        default_recipient: admin@example.com
        mailer:
            enabled: true
            from: noreply@yourdomain.com
            subject: 'New message: {form}'
```

## Overrides

- Twig templates (logical name): `@NowoContactFormBundle/...`
- Twig overrides: `templates/bundles/NowoContactFormBundle/<subpath>` — an application file there **always wins**.
- **Freeze rule:** a full-file override hides every vendor change to that `<subpath>` until you delete or merge it.
  Prefer, in this order: `nowo_ui_kit` layouts / theme (slots, tokens, `theme.bundles.NowoContactFormBundle`) and
  translations; then `web_ui.templates.<page>` with a thin `{% extends '@!NowoContactFormBundle/...' %}` overriding one
  data block, or a single partial; full-file copies last.
- **Recover upstream:** delete (or rename aside) the override, `php bin/console cache:clear`, re-apply only surgical
  customisations; diff against `vendor/nowo-tech/contact-form-bundle/src/Resources/views/<subpath>` first.
- Overridable `<subpath>` list, procedure and the per-page data blocks: [Templates](TEMPLATES.md#overriding-templates-req-twig-001).
- Translations: `translations/NowoContactFormBundle.{locale}.yaml`

## Events

| Event | When | Carries |
|-------|------|---------|
| `ContactSubmissionCreatedEvent` | After a submission was flushed (public form or recorder), before the notifier | `getSubmission()` (an entity of the bundle's manager, detached after the dispatch: read it, never persist or flush it through your manager); since 1.7 `getSubmissionId()`, `getFormSlug()`, `getLocale()`, `getClientReference()`, `getFieldValues()`, `getCreatedAt()` |
| `ContactSubmissionsDeletedEvent` (1.7) | After the admin deleted a submission, and after each flushed chunk of the retention cleanup | `getSubmissionIds()`, `getReason()` (`admin` / `retention`) |

## Using it from a DDD / hexagonal host

The bundle is its own bounded context: six bundle-owned entities, no foreign key to host tables. The host's client is
referenced by id only (`client_reference`, any id type). Both kinds of host are supported.

### Standard Symfony host (default)

The entities are mapped on the default entity manager (same tables); the bundle reads and writes them through its
private entity manager on that manager's connection (2.0, zero-config): a contact form write never flushes your
pending changes. The client of the public form is your security user (or the entity `client_user_accessor` returns,
`client_entity_class`); listeners may read `getSubmission()`. A file upload service implements
`ContactFormFileUploaderInterface` ([File uploads](#file-uploads)).

- Flush your own changes yourself: a change you leave pending is not written by a contact form write.
- Change bundle rows through the bundle's admin and services (or `nowo_contact_form.entity_manager` and flush that),
  never by loading them through the bundle's repositories and flushing your manager.
- An entity of yours that points at a `ContactForm` uses `$entityManager->getReference(ContactForm::class, $id)`.

See [UPGRADING](UPGRADING.md#private-manager-only).

### DDD / hexagonal host (opt-in)

```yaml
doctrine:
    orm:
        default_entity_manager: default
        entity_managers:
            default: { connection: default, mappings: { App: { type: xml, dir: '%kernel.project_dir%/config/doctrine', prefix: 'App\\Domain' } } }
            contact_form: { connection: contact_form }

nowo_contact_form:
    doctrine:
        entity_manager: contact_form       # 1.7: entities, flushes and resets on this manager only
        mapping_type: xml                  # 1.9, optional: the shipped XML mapping instead of the attributes
    client_reference_resolver: App\Infrastructure\ContactForm\ClientReferenceResolver   # returns ClientReference(id, label)
```

```php
use Nowo\ContactFormBundle\Client\ClientReference;
use Nowo\ContactFormBundle\Service\ContactSubmissionRecorderInterface;

final class SendContactMessageHandler
{
    public function __construct(private ContactSubmissionRecorderInterface $recorder) {}

    public function __invoke(SendContactMessage $command): void
    {
        $submissionId = $this->recorder->record(
            formSlug: 'support',
            values: ['email' => $command->email, 'message' => $command->message],
            locale: $command->locale,
            client: new ClientReference((string) $command->customerId, $command->customerName),
            consentGivenAt: $command->consentGivenAt,
        );
    }
}
```

- `mapping_type: xml` (1.9) maps the six bundle entities from `src/Resources/config/doctrine-xml` (same tables and
  columns as the attributes) for managers that load XML mapping only; the default stays `attribute`. See
  [ARCHITECTURE.md](ARCHITECTURE.md) for the ports, SPI and what 2.0 changed.
- The bundle never flushes, clears or resets your manager: submissions, admin edits and the retention cleanup write to
  `contact_form` only, and a closed `contact_form` manager is recovered on the next request or write (FrankenPHP worker
  mode, no services resetter needed). The entities are not mapped on your managers even with `auto_mapping: true`.
- `record()` takes plain values (no Symfony form, no request) and returns the submission id; it flushes the bundle's
  manager and dispatches `ContactSubmissionCreatedEvent` after that flush. Listen to the id getters and translate them
  into your own events / outbox rows.
- **Private entity manager (2.0, the only mode without `doctrine.entity_manager`).** The bundle's writes stay off
  your manager without any configuration: same connection and tables, a private manager of the bundle that never
  flushes your pending changes; see [UPGRADING](UPGRADING.md#private-manager-only).
- **Standard host and your own transaction (LI-CF-L1).** Without `doctrine.entity_manager`, the private manager shares
  your connection: a transaction you open around `record()` includes the submission (savepoint) and your rollback
  undoes it, but the created event and the notification (e-mail) run right after the bundle's flush — **before** your
  transaction commits. If your transaction then
  rolls back, the submission is gone but the event and the e-mail already went out. When you call `record()` inside
  your own transaction, either use a dedicated manager (`doctrine.entity_manager`, its own connection) or call it
  after your commit.
- `client_reference` compares exactly: look submissions up with `client_reference = :id` (the id exactly as given; on
  MySQL / MariaDB the column has a binary, no-pad collation, see UPGRADING).
- A "host controls the transaction" mode (no flush) is not offered: submission ids are database identities, known only
  after the bundle's flush. With a dedicated manager the bundle's transaction never includes your writes.
- The retention cleanup (`nowo:contact-form:cleanup-submissions`) dispatches `ContactSubmissionsDeletedEvent` per chunk so you can
  erase your own copies. Since 1.8 it is also the `SubmissionRetentionCleanerInterface` port, for your own scheduler.
- **Ports without framework types (1.8).** File uploads go through `ContactFormFileUploaderInterface` with bundle VOs
  (`UploadedContactFile`, `ContactFormFileTarget`); notifiers read ids and scalars from `ContactSubmissionNotification`.
  Your adapter maps them to your own domain port:

```php
final class ContactFormAttachmentAdapter implements ContactFormFileUploaderInterface
{
    public function __construct(private AttachmentVault $vault) {}   // your domain port

    public function store(UploadedContactFile $file, ContactFormFileTarget $target): string
    {
        $stream = $file->openStream();
        try {
            return $this->vault->keep($target->formSlug, UploadedContactFile::lastSegment($file->getClientName()), $stream);
        } finally {
            fclose($stream);
        }
    }
}
```
