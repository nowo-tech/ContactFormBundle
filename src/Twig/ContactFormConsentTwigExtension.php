<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Twig;

use Nowo\ContactFormBundle\Consent\ContactFormConsentLabelRenderer;
use Nowo\ContactFormBundle\Consent\ContactFormLegalLinkResolver;
use Nowo\ContactFormBundle\Entity\ContactForm;
use Nowo\ContactFormBundle\Entity\ContactFormTranslation;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * `nowo_contact_form_privacy_link(contactForm, translation, locale = null)` (2.1): the separate privacy link under the
 * consent checkbox, as `{href, text}`, or null.
 *
 * Null when `consent.label_key` is set (the links are inside the consent sentence), when the translation has no
 * privacy policy text (as before 2.1: null, empty or "0"), or when no source gives a URL ({@see ContactFormLegalLinkResolver}). Without
 * the 2.1 options and translation URLs this is exactly the 1.6 rule: the form-level http(s) URL and the translation's
 * text. The locale is the argument, else the current request's, else the translation's.
 */
final class ContactFormConsentTwigExtension extends AbstractExtension
{
    public function __construct(
        private readonly ContactFormLegalLinkResolver $links,
        private readonly ContactFormConsentLabelRenderer $label,
        private readonly ?RequestStack $requestStack = null,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('nowo_contact_form_privacy_link', $this->privacyLink(...)),
        ];
    }

    /**
     * @return array{href: string, text: string}|null
     */
    public function privacyLink(ContactForm $contactForm, ContactFormTranslation $translation, ?string $locale = null): ?array
    {
        $text = $translation->getPrivacyPolicyText();

        // Twig truthiness of the 1.6 template (`translation.privacyPolicyText`): null, '' and '0' show no link.
        if ($this->label->isEnabled() || $text === null || $text === '' || $text === '0') {
            return null;
        }

        $locale ??= $this->requestStack?->getCurrentRequest()?->getLocale() ?? $translation->getLocale();
        $href = $this->links->privacyUrl($contactForm, $translation, $locale);

        return $href === null ? null : ['href' => $href, 'text' => $text];
    }
}
