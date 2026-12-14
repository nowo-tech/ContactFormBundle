<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Consent;

use Nowo\ContactFormBundle\Entity\ContactForm;
use Nowo\ContactFormBundle\Entity\ContactFormTranslation;
use Symfony\Contracts\Translation\TranslatorInterface;

use function htmlspecialchars;
use function strtr;
use function trim;

use const ENT_HTML5;
use const ENT_QUOTES;
use const ENT_SUBSTITUTE;

/**
 * The consent sentence of `consent.label_key` (2.1, CF-LEGAL): one translatable label with `%privacy_url%` and
 * `%terms_url%` placeholders, rendered as HTML.
 *
 * The translated text is escaped first (no markup of the translator or operator survives). Only then each placeholder
 * is replaced, in one pass, by a kit-built `<a href target="_blank" rel="noopener">` element: its URL comes from
 * {@see ContactFormLegalLinkResolver} (http(s) or a same-origin path) and is attribute-escaped, its text is escaped.
 * A placeholder without a URL becomes its escaped link text, without a link.
 *
 * Link texts: privacy = `ContactFormTranslation::privacyPolicyText` when that translation is the request locale's, else
 * `nowo_contact_form.public.privacy_link_text`;
 * terms = `nowo_contact_form.public.terms_link_text` (domain NowoContactFormBundle; a host overrides them in its own
 * translation files).
 */
final readonly class ContactFormConsentLabelRenderer
{
    public const PRIVACY_PLACEHOLDER = '%privacy_url%';

    public const TERMS_PLACEHOLDER = '%terms_url%';

    public const DEFAULT_LABEL_DOMAIN = 'messages';

    private const BUNDLE_DOMAIN = 'NowoContactFormBundle';

    public function __construct(
        private TranslatorInterface $translator,
        private ContactFormLegalLinkResolver $links,
        private ?string $labelKey = null,
        private string $labelDomain = self::DEFAULT_LABEL_DOMAIN,
    ) {
    }

    /**
     * Whether `consent.label_key` is set (null keeps the 1.x label and the separate privacy link).
     */
    public function isEnabled(): bool
    {
        return $this->labelKey !== null;
    }

    /**
     * The consent label as safe HTML, or null when `consent.label_key` is not set.
     */
    public function render(ContactForm $form, ContactFormTranslation $translation, string $locale): ?string
    {
        if ($this->labelKey === null) {
            return null;
        }

        $label = self::escape($this->translator->trans($this->labelKey, [], $this->labelDomain, $locale));

        // The operator's link text only when the translation is the request locale's (a fallback translation's text
        // would be in another language than the sentence).
        $privacyText = $translation->getLocale() === $locale ? trim((string) $translation->getPrivacyPolicyText()) : '';
        if ($privacyText === '') {
            $privacyText = $this->translator->trans('nowo_contact_form.public.privacy_link_text', [], self::BUNDLE_DOMAIN, $locale);
        }

        $termsText = $this->translator->trans('nowo_contact_form.public.terms_link_text', [], self::BUNDLE_DOMAIN, $locale);

        // strtr() with an array replaces in one pass: a link text holding a placeholder is never expanded again.
        return strtr($label, [
            self::PRIVACY_PLACEHOLDER => self::link($this->links->privacyUrl($form, $translation, $locale), $privacyText),
            self::TERMS_PLACEHOLDER   => self::link($this->links->termsUrl($translation, $locale), $termsText),
        ]);
    }

    private static function link(?string $url, string $text): string
    {
        if ($url === null) {
            return self::escape($text);
        }

        return '<a href="' . self::escape($url) . '" target="_blank" rel="noopener">' . self::escape($text) . '</a>';
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }
}
