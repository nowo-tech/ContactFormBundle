<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Tests\Unit\Consent;

use Nowo\ContactFormBundle\Consent\ContactFormConsentRoutesCacheWarmer;
use Nowo\ContactFormBundle\Exception\ContactFormConsentConfigurationException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RouterInterface;

#[CoversClass(ContactFormConsentRoutesCacheWarmer::class)]
final class ContactFormConsentRoutesCacheWarmerTest extends TestCase
{
    public function testRoutesWithTheLocaleParameterPass(): void
    {
        $warmer = new ContactFormConsentRoutesCacheWarmer($this->router(), ['legal_privacy', 'legal_terms', 'host_locale'], '_locale');

        self::assertTrue($warmer->isOptional());
        self::assertSame([], $warmer->warmUp('/tmp'));
    }

    public function testNullLocaleParameterAcceptsARouteWithoutLocale(): void
    {
        self::assertSame([], (new ContactFormConsentRoutesCacheWarmer($this->router(), ['static_privacy'], null))->warmUp('/tmp'));
    }

    public function testMissingRouteFailsTheWarmup(): void
    {
        $this->expectException(ContactFormConsentConfigurationException::class);
        $this->expectExceptionMessage('route "legal_cookies" does not exist');

        (new ContactFormConsentRoutesCacheWarmer($this->router(), ['legal_privacy', 'legal_cookies'], '_locale'))->warmUp('/tmp');
    }

    public function testRouteWithoutTheLocaleParameterFailsTheWarmup(): void
    {
        $this->expectException(ContactFormConsentConfigurationException::class);
        $this->expectExceptionMessage('route "static_privacy" (/privacy) does not take the "_locale" parameter');

        (new ContactFormConsentRoutesCacheWarmer($this->router(), ['static_privacy'], '_locale'))->warmUp('/tmp');
    }

    public function testRouteWithAnotherMandatoryParameterFailsTheWarmup(): void
    {
        $this->expectException(ContactFormConsentConfigurationException::class);
        $this->expectExceptionMessage('route "legal_page" (/{_locale}/legal/{slug}) needs the parameter(s) "slug" without a default');

        (new ContactFormConsentRoutesCacheWarmer($this->router(), ['legal_page'], '_locale'))->warmUp('/tmp');
    }

    public function testOtherParametersWithDefaultsPass(): void
    {
        self::assertSame([], (new ContactFormConsentRoutesCacheWarmer($this->router(), ['legal_default'], '_locale'))->warmUp('/tmp'));
    }

    public function testNullLocaleParameterStillRejectsAMandatoryParameter(): void
    {
        $this->expectException(ContactFormConsentConfigurationException::class);
        $this->expectExceptionMessage('needs the parameter(s) "_locale"');

        (new ContactFormConsentRoutesCacheWarmer($this->router(), ['legal_privacy'], null))->warmUp('/tmp');
    }

    private function router(): RouterInterface
    {
        $collection = new RouteCollection();
        $collection->add('legal_privacy', new Route('/{_locale}/privacy'));
        $collection->add('legal_terms', new Route('/{_locale}/terms'));
        $collection->add('host_locale', new Route('/terms', host: '{_locale}.example.com'));
        $collection->add('legal_page', new Route('/{_locale}/legal/{slug}'));
        $collection->add('legal_default', new Route('/{_locale}/legal/{slug}', ['slug' => 'privacy']));
        $collection->add('static_privacy', new Route('/privacy'));

        $router = $this->createStub(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($collection);

        return $router;
    }
}
