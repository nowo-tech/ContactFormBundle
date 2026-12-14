<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Tests\Unit\Twig;

use Nowo\ContactFormBundle\Consent\ContactFormConsentLabelRenderer;
use Nowo\ContactFormBundle\Consent\ContactFormLegalLinkResolver;
use Nowo\ContactFormBundle\Entity\ContactForm;
use Nowo\ContactFormBundle\Entity\ContactFormTranslation;
use Nowo\ContactFormBundle\Twig\ContactFormConsentTwigExtension;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Translation\IdentityTranslator;

#[CoversClass(ContactFormConsentTwigExtension::class)]
final class ContactFormConsentTwigExtensionTest extends TestCase
{
    public function testRegistersTheFunction(): void
    {
        $functions = (new ContactFormConsentTwigExtension(new ContactFormLegalLinkResolver(), $this->label(null)))->getFunctions();

        self::assertCount(1, $functions);
        self::assertSame('nowo_contact_form_privacy_link', $functions[0]->getName());
    }

    public function testDefaultsKeepThe20Rule(): void
    {
        $extension = new ContactFormConsentTwigExtension(new ContactFormLegalLinkResolver(), $this->label(null));
        $form      = (new ContactForm())->setPrivacyPolicyUrl('https://example.com/p');

        self::assertSame(['href' => 'https://example.com/p', 'text' => 'Privacy'], $extension->privacyLink($form, (new ContactFormTranslation())->setPrivacyPolicyText('Privacy')));
        self::assertSame(['href' => 'https://example.com/p', 'text' => ' '], $extension->privacyLink($form, (new ContactFormTranslation())->setPrivacyPolicyText(' ')), 'a blank text was truthy in Twig');
        self::assertNull($extension->privacyLink($form, (new ContactFormTranslation())->setPrivacyPolicyText('0')), '"0" was falsy in Twig');
        self::assertNull($extension->privacyLink($form, (new ContactFormTranslation())->setPrivacyPolicyText('')));
        self::assertNull($extension->privacyLink($form, new ContactFormTranslation()));
        self::assertNull($extension->privacyLink((new ContactForm())->setPrivacyPolicyUrl('javascript:alert(1)'), (new ContactFormTranslation())->setPrivacyPolicyText('Privacy')));
    }

    public function testLocaleFromArgumentThenRequestThenTranslation(): void
    {
        $collection = new RouteCollection();
        $collection->add('legal_privacy', new Route('/{_locale}/privacy'));
        $resolver    = new ContactFormLegalLinkResolver(new UrlGenerator($collection, new RequestContext()), 'legal_privacy');
        $translation = (new ContactFormTranslation())->setLocale('en')->setPrivacyPolicyText('Privacy');

        $noRequest = new ContactFormConsentTwigExtension($resolver, $this->label(null));
        self::assertSame('/en/privacy', $noRequest->privacyLink(new ContactForm(), $translation)['href'] ?? null);
        self::assertSame('/de/privacy', $noRequest->privacyLink(new ContactForm(), $translation, 'de')['href'] ?? null);

        $stack   = new RequestStack();
        $request = new Request();
        $request->setLocale('fr');
        $stack->push($request);
        $withRequest = new ContactFormConsentTwigExtension($resolver, $this->label(null), $stack);
        self::assertSame('/fr/privacy', $withRequest->privacyLink(new ContactForm(), $translation)['href'] ?? null, 'the request locale, not the fallback translation');

        self::assertSame('/en/privacy', (new ContactFormConsentTwigExtension($resolver, $this->label(null), new RequestStack()))->privacyLink(new ContactForm(), $translation)['href'] ?? null);
    }

    public function testNoSeparateLinkWhenTheSentenceCarriesTheLinks(): void
    {
        $extension = new ContactFormConsentTwigExtension(new ContactFormLegalLinkResolver(), $this->label('site.consent'));

        self::assertNull($extension->privacyLink((new ContactForm())->setPrivacyPolicyUrl('https://example.com/p'), (new ContactFormTranslation())->setPrivacyPolicyText('Privacy')));
    }

    private function label(?string $key): ContactFormConsentLabelRenderer
    {
        return new ContactFormConsentLabelRenderer(new IdentityTranslator(), new ContactFormLegalLinkResolver(), $key);
    }
}
