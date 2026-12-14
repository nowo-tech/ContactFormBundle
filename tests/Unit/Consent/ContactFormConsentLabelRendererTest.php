<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Tests\Unit\Consent;

use Nowo\ContactFormBundle\Consent\ContactFormConsentLabelRenderer;
use Nowo\ContactFormBundle\Consent\ContactFormLegalLinkResolver;
use Nowo\ContactFormBundle\Entity\ContactForm;
use Nowo\ContactFormBundle\Entity\ContactFormTranslation;
use Nowo\ContactFormBundle\Exception\ContactFormConsentConfigurationException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Translation\Loader\ArrayLoader;
use Symfony\Component\Translation\Translator;

/**
 * The `consent.label_key` sentence (2.1, CF-LEGAL): translator and operator text is escaped, only kit-built links are
 * markup. Every test parses the output and asserts the exact element set, not only the absence of a string.
 */
#[CoversClass(ContactFormConsentLabelRenderer::class)]
final class ContactFormConsentLabelRendererTest extends TestCase
{
    private const SENTENCE = 'I have read the %privacy_url% and the %terms_url%.';

    public function testDisabledWithoutLabelKey(): void
    {
        $renderer = new ContactFormConsentLabelRenderer($this->translator([]), new ContactFormLegalLinkResolver());

        self::assertFalse($renderer->isEnabled());
        self::assertNull($renderer->render(new ContactForm(), new ContactFormTranslation(), 'en'));
    }

    public function testSentenceWithBothRouteLinksForTheRequestLocale(): void
    {
        $renderer = $this->renderer(['site.consent' => 'He leído la %privacy_url% y los %terms_url%.'], 'es');

        self::assertTrue($renderer->isEnabled());
        self::assertSame(
            'He leído la <a href="/es/privacy" target="_blank" rel="noopener">política de privacidad</a> y los <a href="/es/terms" target="_blank" rel="noopener">términos de uso</a>.',
            $renderer->render(new ContactForm(), new ContactFormTranslation(), 'es'),
        );
    }

    public function testPrivacyTextOfTheTranslationAndMissingUrlsBecomePlainText(): void
    {
        $renderer    = new ContactFormConsentLabelRenderer($this->translator(['site.consent' => self::SENTENCE]), new ContactFormLegalLinkResolver(), 'site.consent');
        $translation = (new ContactFormTranslation())->setPrivacyPolicyText('Our privacy notice');

        // No route, no translation URL, no form URL: the link texts stay, without links.
        self::assertSame('I have read the Our privacy notice and the terms of use.', $renderer->render(new ContactForm(), $translation, 'en'));

        $translation->setPrivacyPolicyText('   ');
        self::assertSame(
            'I have read the <a href="https://example.com/p" target="_blank" rel="noopener">privacy policy</a> and the terms of use.',
            $renderer->render((new ContactForm())->setPrivacyPolicyUrl('https://example.com/p'), $translation, 'en'),
            'blank privacy text falls back to the kit text; form URL is the fallback link',
        );
    }

    public function testFallbackTranslationTextIsNotMixedIntoAnotherLanguage(): void
    {
        $renderer    = $this->renderer(['site.consent' => 'Lea la %privacy_url%.'], 'es');
        $translation = (new ContactFormTranslation())->setLocale('en')->setPrivacyPolicyText('Privacy notice');

        self::assertSame('Lea la <a href="/es/privacy" target="_blank" rel="noopener">política de privacidad</a>.', $renderer->render(new ContactForm(), $translation, 'es'));
    }

    /**
     * Markup in the translated label (translator or host translation file) is shown as text, never parsed.
     */
    public function testMarkupInTheLabelIsEscaped(): void
    {
        $label    = '<img src=x onerror=alert(1)><a href="javascript:alert(2)">click</a> "quoted" \'single\' & %privacy_url% <script>alert(3)</script>';
        $renderer = $this->renderer(['site.consent' => $label], 'en');
        $html     = (string) $renderer->render(new ContactForm(), new ContactFormTranslation(), 'en');

        self::assertStringNotContainsString('<img', $html);
        self::assertStringNotContainsString('<script', $html);
        self::assertStringNotContainsString('"javascript:', $html);
        self::assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $html);
        self::assertStringContainsString('&amp;', $html);

        $links = $this->links($html);
        self::assertSame(['/en/privacy'], $links, 'the only element is the kit-built privacy link');
    }

    /**
     * The host's 2.0 pattern `<a href="%privacy_url%">…</a>` inside the translation is not supported: it is escaped
     * (the URL lands in text, not in an attribute) instead of trusted.
     */
    public function testPlaceholderInsideTranslatorMarkupIsNotTrusted(): void
    {
        $renderer = $this->renderer(['site.consent' => '<a href="%privacy_url%" onclick="alert(1)">privacy</a>'], 'en');
        $html     = (string) $renderer->render(new ContactForm(), new ContactFormTranslation(), 'en');

        self::assertSame(['/en/privacy'], $this->links($html));
        self::assertStringNotContainsString('onclick="', $html);
        self::assertStringStartsWith('&lt;a href=&quot;<a href="/en/privacy"', $html);
    }

    /**
     * Operator text (privacy link text) and operator URLs (translation / form) cannot add markup or attributes.
     */
    public function testOperatorTextAndUrlsCannotInjectMarkup(): void
    {
        $renderer    = new ContactFormConsentLabelRenderer($this->translator(['site.consent' => self::SENTENCE]), new ContactFormLegalLinkResolver(), 'site.consent');
        $translation = (new ContactFormTranslation())
            ->setPrivacyPolicyText('<b>x</b>" onmouseover="alert(1) %terms_url%')
            ->setPrivacyPolicyUrl('https://example.com/p" onmouseover="alert(1)')
            ->setTermsUrl('javascript:alert(1)');

        $html    = (string) $renderer->render(new ContactForm(), $translation, 'en');
        $crawler = new Crawler('<div>' . $html . '</div>');
        $anchors = $crawler->filter('a');

        self::assertCount(1, $anchors, 'the javascript: terms URL is not a link');
        self::assertSame('https://example.com/p" onmouseover="alert(1)', $anchors->attr('href'), 'the quote stays inside href');
        self::assertNull($anchors->attr('onmouseover'));
        self::assertSame('<b>x</b>" onmouseover="alert(1) %terms_url%', $anchors->text(), 'operator text is text; its placeholder is not expanded');
        self::assertCount(0, $crawler->filter('b'));
        self::assertSame(['href', 'target', 'rel'], $this->attributeNames($anchors));
    }

    /**
     * A route that yields a javascript: URL is refused loudly; nothing is rendered.
     */
    public function testRouteYieldingJavascriptUrlIsRefused(): void
    {
        $generator = $this->createStub(UrlGeneratorInterface::class);
        $generator->method('generate')->willReturn('javascript:alert(document.cookie)');
        $renderer = new ContactFormConsentLabelRenderer(
            $this->translator(['site.consent' => self::SENTENCE]),
            new ContactFormLegalLinkResolver($generator, 'legal_privacy'),
            'site.consent',
        );

        $this->expectException(ContactFormConsentConfigurationException::class);

        $renderer->render(new ContactForm(), new ContactFormTranslation(), 'en');
    }

    public function testCustomLabelDomain(): void
    {
        $translator = new Translator('en');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', ['consent' => 'Accept %privacy_url%'], 'en', 'legal');
        $translator->addResource('array', ['nowo_contact_form.public.privacy_link_text' => 'privacy'], 'en', 'NowoContactFormBundle');

        $renderer = new ContactFormConsentLabelRenderer($translator, new ContactFormLegalLinkResolver(), 'consent', 'legal');

        self::assertSame('Accept privacy', $renderer->render(new ContactForm(), new ContactFormTranslation(), 'en'));
    }

    /**
     * @param array<string, string> $messages
     */
    private function renderer(array $messages, string $locale): ContactFormConsentLabelRenderer
    {
        $collection = new RouteCollection();
        $collection->add('legal_privacy', new Route('/{_locale}/privacy'));
        $collection->add('legal_terms', new Route('/{_locale}/terms'));

        return new ContactFormConsentLabelRenderer(
            $this->translator($messages, $locale),
            new ContactFormLegalLinkResolver(new UrlGenerator($collection, new RequestContext()), 'legal_privacy', 'legal_terms'),
            'site.consent',
        );
    }

    /**
     * @param array<string, string> $messages
     */
    private function translator(array $messages, string $locale = 'en'): Translator
    {
        $translator = new Translator($locale);
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', $messages, $locale, 'messages');
        $translator->addResource('array', [
            'nowo_contact_form.public.privacy_link_text' => $locale === 'es' ? 'política de privacidad' : 'privacy policy',
            'nowo_contact_form.public.terms_link_text'   => $locale === 'es' ? 'términos de uso' : 'terms of use',
        ], $locale, 'NowoContactFormBundle');

        return $translator;
    }

    /**
     * @return list<string>
     */
    private function links(string $html): array
    {
        return (new Crawler('<div>' . $html . '</div>'))->filter('a')->each(static fn (Crawler $a): string => (string) $a->attr('href'));
    }

    /**
     * @return list<string>
     */
    private function attributeNames(Crawler $element): array
    {
        $names = [];
        foreach ($element->getNode(0)->attributes ?? [] as $attribute) {
            $names[] = $attribute->nodeName;
        }

        return $names;
    }
}
