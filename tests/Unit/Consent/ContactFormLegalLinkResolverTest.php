<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Tests\Unit\Consent;

use Nowo\ContactFormBundle\Consent\ContactFormLegalLinkResolver;
use Nowo\ContactFormBundle\Entity\ContactForm;
use Nowo\ContactFormBundle\Entity\ContactFormTranslation;
use Nowo\ContactFormBundle\Exception\ContactFormConsentConfigurationException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Exception\InvalidParameterException;
use Symfony\Component\Routing\Exception\MissingMandatoryParametersException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

/**
 * Precedence of the consent legal links (2.1, CF-LEGAL): route > translation > form for privacy, route > translation
 * for terms; unsafe URLs never become links.
 */
#[CoversClass(ContactFormLegalLinkResolver::class)]
final class ContactFormLegalLinkResolverTest extends TestCase
{
    public function testWithoutOptionsOnlyTheFormUrlIsUsedAsIn20(): void
    {
        $resolver = new ContactFormLegalLinkResolver();

        self::assertSame('https://example.com/privacy', $resolver->privacyUrl($this->form('https://example.com/privacy'), new ContactFormTranslation(), 'es'));
        self::assertNull($resolver->privacyUrl($this->form(null), new ContactFormTranslation(), 'es'));
        self::assertNull($resolver->termsUrl(new ContactFormTranslation(), 'es'));
    }

    public function testPrecedenceRouteThenTranslationThenForm(): void
    {
        $form        = $this->form('https://example.com/form-privacy');
        $translation = (new ContactFormTranslation())
            ->setPrivacyPolicyUrl('https://example.com/es/privacidad')
            ->setTermsUrl('https://example.com/es/terminos');

        $none = new ContactFormLegalLinkResolver($this->generator());
        self::assertSame('https://example.com/es/privacidad', $none->privacyUrl($form, $translation, 'es'), 'translation > form');
        self::assertSame('https://example.com/es/terminos', $none->termsUrl($translation, 'es'));

        $routes = new ContactFormLegalLinkResolver($this->generator(), 'legal_privacy', 'legal_terms');
        self::assertSame('/es/privacy', $routes->privacyUrl($form, $translation, 'es'), 'route > translation');
        self::assertSame('/fr/terms', $routes->termsUrl($translation, 'fr'), 'route > translation, request locale');

        $translation->setPrivacyPolicyUrl(null);
        self::assertSame('https://example.com/form-privacy', $none->privacyUrl($form, $translation, 'es'), 'form is the fallback');
    }

    public function testCustomLocaleParameterAndNoLocaleParameter(): void
    {
        $collection = new RouteCollection();
        $collection->add('legal', new Route('/{lang}/legal'));
        $collection->add('static', new Route('/privacy'));
        $generator = new UrlGenerator($collection, new RequestContext());

        self::assertSame('/de/legal', (new ContactFormLegalLinkResolver($generator, 'legal', null, 'lang'))->privacyUrl($this->form(null), new ContactFormTranslation(), 'de'));
        self::assertSame('/privacy', (new ContactFormLegalLinkResolver($generator, 'static', null, null))->privacyUrl($this->form(null), new ContactFormTranslation(), 'de'));
    }

    /**
     * Stored operator URLs follow the 1.6 rule: only http(s) is a link; anything else counts as unset.
     */
    public function testUnsafeStoredUrlsAreSkipped(): void
    {
        $resolver    = new ContactFormLegalLinkResolver();
        $translation = (new ContactFormTranslation())->setPrivacyPolicyUrl('javascript:alert(1)')->setTermsUrl('data:text/html,<script>alert(1)</script>');

        self::assertSame('https://example.com/p', $resolver->privacyUrl($this->form('https://example.com/p'), $translation, 'en'));
        self::assertNull($resolver->privacyUrl($this->form('JAVASCRIPT:alert(1)'), $translation, 'en'));
        self::assertNull($resolver->termsUrl($translation, 'en'));
        self::assertSame('HTTPS://EXAMPLE.COM/P', ContactFormLegalLinkResolver::storedUrl('HTTPS://EXAMPLE.COM/P'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function unsafeGeneratedUrls(): iterable
    {
        yield 'javascript' => ['javascript:alert(1)'];
        yield 'javascript after spaces' => [' javascript:alert(1)'];
        yield 'data' => ['data:text/html;base64,PHNjcmlwdD4='];
        yield 'protocol relative' => ['//evil.example/privacy'];
        yield 'backslash' => ['/\\evil.example'];
        yield 'quote breaking out' => ['https://example.com/" onmouseover="alert(1)'];
        yield 'newline' => ["https://example.com/\nprivacy"];
        yield 'dot segment' => ['/legal/../admin'];
        yield 'relative without slash' => ['privacy'];
        yield 'relative path with markup' => ['/es/"><svg/onload=alert(1)>'];
        yield 'absolute url with markup' => ["https://example.com/'><svg/onload=alert(1)>"];
    }

    #[DataProvider('unsafeGeneratedUrls')]
    public function testARouteGeneratingAnUnsafeUrlFailsLoud(string $url): void
    {
        $generator = $this->createStub(UrlGeneratorInterface::class);
        $generator->method('generate')->willReturn($url);

        $this->expectException(ContactFormConsentConfigurationException::class);
        $this->expectExceptionMessage('neither http(s) nor a same-origin path');

        (new ContactFormLegalLinkResolver($generator, 'legal_privacy'))->privacyUrl($this->form('https://example.com/p'), new ContactFormTranslation(), 'en');
    }

    public function testSafeGeneratedUrls(): void
    {
        self::assertTrue(ContactFormLegalLinkResolver::isSafeGeneratedUrl('https://example.com/es/privacy?x=1#y'));
        self::assertTrue(ContactFormLegalLinkResolver::isSafeGeneratedUrl('http://example.com'));
        self::assertTrue(ContactFormLegalLinkResolver::isSafeGeneratedUrl('/es/privacy'));
        self::assertFalse(ContactFormLegalLinkResolver::isSafeGeneratedUrl('https://exa mple.com'));
        self::assertFalse(ContactFormLegalLinkResolver::isSafeGeneratedUrl('https://example.com\\@evil'));
    }

    public function testMissingRouteFailsLoud(): void
    {
        $this->expectException(ContactFormConsentConfigurationException::class);
        $this->expectExceptionMessage('route "nope" does not exist');

        (new ContactFormLegalLinkResolver($this->generator(), null, 'nope'))->termsUrl(new ContactFormTranslation(), 'en');
    }

    public function testRouteNeedingMoreParametersFailsLoud(): void
    {
        $collection = new RouteCollection();
        $collection->add('legal', new Route('/{_locale}/legal/{page}'));

        try {
            (new ContactFormLegalLinkResolver(new UrlGenerator($collection, new RequestContext()), 'legal'))->privacyUrl($this->form(null), new ContactFormTranslation(), 'en');
            self::fail('Expected a configuration exception.');
        } catch (ContactFormConsentConfigurationException $exception) {
            self::assertStringContainsString('needs parameters the kit does not pass (it passes only "_locale")', $exception->getMessage());
            self::assertInstanceOf(MissingMandatoryParametersException::class, $exception->getPrevious());
        }
    }

    public function testRouteWithoutRouterFailsLoud(): void
    {
        $this->expectException(ContactFormConsentConfigurationException::class);
        $this->expectExceptionMessage('no router is available');

        (new ContactFormLegalLinkResolver(null, 'legal_privacy'))->privacyUrl($this->form(null), new ContactFormTranslation(), 'en');
    }

    /**
     * A locale the route refuses (strict router: exception; `strict_requirements: false`: empty URL; `null` skips the check) gives no route link for that
     * locale, so the translation / form URL applies.
     */
    public function testLocaleRefusedByTheRouteFallsBackToStoredUrls(): void
    {
        $collection = new RouteCollection();
        $collection->add('legal_privacy', new Route('/{_locale}/privacy', [], ['_locale' => 'es|en']));
        $strict = new UrlGenerator($collection, new RequestContext());
        $form   = $this->form('https://example.com/p');

        self::assertSame('/en/privacy', (new ContactFormLegalLinkResolver($strict, 'legal_privacy'))->privacyUrl($form, new ContactFormTranslation(), 'en'));
        self::assertSame('https://example.com/p', (new ContactFormLegalLinkResolver($strict, 'legal_privacy'))->privacyUrl($form, new ContactFormTranslation(), 'de'));

        $lenient = new UrlGenerator($collection, new RequestContext());
        $lenient->setStrictRequirements(false);
        self::assertSame('https://example.com/p', (new ContactFormLegalLinkResolver($lenient, 'legal_privacy'))->privacyUrl($form, new ContactFormTranslation(), 'de'), 'false: the router logs and answers an empty URL');

        $unchecked = new UrlGenerator($collection, new RequestContext());
        $unchecked->setStrictRequirements(null);
        self::assertSame('/de/privacy', (new ContactFormLegalLinkResolver($unchecked, 'legal_privacy'))->privacyUrl($form, new ContactFormTranslation(), 'de'), 'null: the router does not check requirements');

        $thrower = $this->createStub(UrlGeneratorInterface::class);
        $thrower->method('generate')->willThrowException(new InvalidParameterException('refused'));
        self::assertNull((new ContactFormLegalLinkResolver($thrower, null, 'legal_terms'))->termsUrl(new ContactFormTranslation(), 'de'));
    }

    public function testRouteNotFoundIsWrapped(): void
    {
        $generator = $this->createStub(UrlGeneratorInterface::class);
        $generator->method('generate')->willThrowException(new RouteNotFoundException('missing'));

        try {
            (new ContactFormLegalLinkResolver($generator, 'legal_privacy'))->privacyUrl($this->form(null), new ContactFormTranslation(), 'en');
            self::fail('Expected a configuration exception.');
        } catch (ContactFormConsentConfigurationException $exception) {
            self::assertInstanceOf(RouteNotFoundException::class, $exception->getPrevious());
        }
    }

    private function generator(): UrlGeneratorInterface
    {
        $collection = new RouteCollection();
        $collection->add('legal_privacy', new Route('/{_locale}/privacy'));
        $collection->add('legal_terms', new Route('/{_locale}/terms'));

        return new UrlGenerator($collection, new RequestContext());
    }

    private function form(?string $privacyUrl): ContactForm
    {
        return (new ContactForm())->setPrivacyPolicyUrl($privacyUrl);
    }
}
