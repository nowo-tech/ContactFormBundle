<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Consent;

use Nowo\ContactFormBundle\Entity\ContactForm;
use Nowo\ContactFormBundle\Entity\ContactFormTranslation;
use Nowo\ContactFormBundle\Exception\ContactFormConsentConfigurationException;
use Nowo\ContactFormBundle\Security\SafeRelativePath;
use Symfony\Component\Routing\Exception\InvalidParameterException;
use Symfony\Component\Routing\Exception\MissingMandatoryParametersException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

use function preg_match;
use function sprintf;

/**
 * Legal links of the public consent (2.1, CF-LEGAL): the privacy policy and terms of use URL for a form, a translation
 * and the request locale.
 *
 * Precedence, first non-empty wins:
 *
 * - privacy: `consent.privacy_route` > `ContactFormTranslation::privacyPolicyUrl` > `ContactForm::privacyPolicyUrl`;
 * - terms: `consent.terms_route` > `ContactFormTranslation::termsUrl` > none.
 *
 * Stored URLs are links only when they start with http:// or https:// (the 1.6 rule of the form-level URL); any other
 * stored value counts as unset and the next source applies. A route URL must be http(s) or a same-origin path
 * ({@see SafeRelativePath}); any other result is a configuration error and throws. A route that does not exist or
 * misses a parameter throws too; a route whose requirements refuse the locale (or a router with
 * `strict_requirements: false`, which answers an empty URL for it) gives no URL for that locale, so the next source
 * applies. With `strict_requirements: null` the router does not check requirements and the URL is used as generated.
 *
 * Stateless (REQ-RUNTIME-003 worker mode): the locale is an argument, nothing is memoised.
 */
final readonly class ContactFormLegalLinkResolver
{
    public const DEFAULT_ROUTE_LOCALE_PARAMETER = '_locale';

    public function __construct(
        private ?UrlGeneratorInterface $urlGenerator = null,
        private ?string $privacyRoute = null,
        private ?string $termsRoute = null,
        private ?string $routeLocaleParameter = self::DEFAULT_ROUTE_LOCALE_PARAMETER,
    ) {
    }

    /**
     * The privacy policy URL, or null when no source gives one.
     */
    public function privacyUrl(ContactForm $form, ContactFormTranslation $translation, string $locale): ?string
    {
        return $this->routeUrl($this->privacyRoute, $locale)
            ?? self::storedUrl($translation->getPrivacyPolicyUrl())
            ?? self::storedUrl($form->getPrivacyPolicyUrl());
    }

    /**
     * The terms of use URL, or null when no source gives one (there is no form-level terms URL).
     */
    public function termsUrl(ContactFormTranslation $translation, string $locale): ?string
    {
        return $this->routeUrl($this->termsRoute, $locale)
            ?? self::storedUrl($translation->getTermsUrl());
    }

    /**
     * A stored (operator) URL is a link only with an http:// or https:// scheme, as the form-level URL since 1.6.
     */
    public static function storedUrl(?string $url): ?string
    {
        return $url !== null && preg_match('{^https?://}i', $url) === 1 ? $url : null;
    }

    /**
     * A generated URL is linked only when it is http(s) without whitespace, control characters, quotes, angle brackets or
     * backslashes (a router percent-encodes them; their presence means a broken generator), or a same-origin path.
     */
    public static function isSafeGeneratedUrl(string $url): bool
    {
        if (preg_match('{[\x22\x27\x3c\x3e]}', $url) === 1) {
            return false;
        }

        return preg_match('{^https?://[^\x00-\x20\x7f\\\\]+$}i', $url) === 1 || SafeRelativePath::isSafe($url);
    }

    private function routeUrl(?string $route, string $locale): ?string
    {
        if ($route === null) {
            return null;
        }

        if (!$this->urlGenerator instanceof UrlGeneratorInterface) {
            throw new ContactFormConsentConfigurationException(sprintf('nowo_contact_form.consent route "%s" is set but no router is available.', $route));
        }

        $parameters = $this->routeLocaleParameter !== null ? [$this->routeLocaleParameter => $locale] : [];

        try {
            $url = $this->urlGenerator->generate($route, $parameters);
        } catch (RouteNotFoundException $exception) {
            throw new ContactFormConsentConfigurationException(sprintf('nowo_contact_form.consent route "%s" does not exist.', $route), 0, $exception);
        } catch (MissingMandatoryParametersException $exception) {
            throw new ContactFormConsentConfigurationException(sprintf('nowo_contact_form.consent route "%s" needs parameters the kit does not pass (it passes only "%s"): %s', $route, $this->routeLocaleParameter ?? '', $exception->getMessage()), 0, $exception);
        } catch (InvalidParameterException) {
            // The route's requirements refuse this locale: no link for it from the route.
            return null;
        }

        if ($url === '') {
            // Router with strict_requirements: false refusing the locale (it logs and answers an empty URL).
            return null;
        }

        if (!self::isSafeGeneratedUrl($url)) {
            throw new ContactFormConsentConfigurationException(sprintf('nowo_contact_form.consent route "%s" generated a URL that is neither http(s) nor a same-origin path; it is not linked.', $route));
        }

        return $url;
    }
}
