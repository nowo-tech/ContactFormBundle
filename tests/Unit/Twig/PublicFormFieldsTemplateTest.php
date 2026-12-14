<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Tests\Unit\Twig;

use Nowo\ContactFormBundle\Consent\ContactFormConsentLabelRenderer;
use Nowo\ContactFormBundle\Consent\ContactFormLegalLinkResolver;
use Nowo\ContactFormBundle\Entity\ContactForm;
use Nowo\ContactFormBundle\Entity\ContactFormTranslation;
use Nowo\ContactFormBundle\Twig\ContactFormConsentTwigExtension;
use Nowo\UiKitBundle\Theme\Theme;
use Nowo\UiKitBundle\Twig\ThemeExtension;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Bridge\Twig\Form\TwigRendererEngine;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormRenderer;
use Symfony\Component\Form\Forms;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Translation\IdentityTranslator;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\FactoryRuntimeLoader;

use function dirname;

/**
 * 2.1 owner rule: without the consent options and translation URLs, `public/_form_fields.html.twig` renders
 * byte-for-byte what the 2.0.3 template rendered (fixture `tests/Fixtures/templates/form_fields_2_0.html.twig`).
 */
#[CoversNothing]
final class PublicFormFieldsTemplateTest extends TestCase
{
    /**
     * @return iterable<string, array{?string, ?string, bool}>
     */
    public static function cases(): iterable
    {
        yield 'https url and text' => ['https://example.com/privacy?a=1&b="2"', 'Privacy <policy>', true];
        yield 'uppercase scheme' => ['HTTPS://EXAMPLE.COM/P', 'Privacy', true];
        yield 'javascript url' => ['javascript:alert(1)', 'Privacy', true];
        yield 'no url' => [null, 'Privacy', true];
        yield 'no text' => ['https://example.com/privacy', null, true];
        yield 'empty text' => ['https://example.com/privacy', '', true];
        yield 'zero text' => ['https://example.com/privacy', '0', true];
        yield 'blank text' => ['https://example.com/privacy', '  ', true];
        yield 'no consent field' => ['https://example.com/privacy', 'Privacy', false];
    }

    #[DataProvider('cases')]
    public function testDefaultOutputIsByteIdenticalTo20(?string $url, ?string $text, bool $consent): void
    {
        $form        = (new ContactForm())->setPrivacyPolicyUrl($url);
        $translation = (new ContactFormTranslation())->setLocale('en')->setPrivacyPolicyText($text);
        $extension   = new ContactFormConsentTwigExtension(new ContactFormLegalLinkResolver(), new ContactFormConsentLabelRenderer(new IdentityTranslator(), new ContactFormLegalLinkResolver()));

        self::assertSame(
            $this->render('@Fixtures/form_fields_2_0.html.twig', $extension, $form, $translation, $consent),
            $this->render('@NowoContactFormBundle/public/_form_fields.html.twig', $extension, $form, $translation, $consent),
        );
    }

    public function testRouteLinkReplacesTheStoredUrlAndLabelKeyDropsTheSeparateLink(): void
    {
        $collection = new RouteCollection();
        $collection->add('legal_privacy', new Route('/{_locale}/privacy'));
        $resolver    = new ContactFormLegalLinkResolver(new UrlGenerator($collection, new RequestContext()), 'legal_privacy');
        $form        = (new ContactForm())->setPrivacyPolicyUrl('https://example.com/privacy');
        $translation = (new ContactFormTranslation())->setLocale('es')->setPrivacyPolicyText('Privacidad');

        $html = $this->render('@NowoContactFormBundle/public/_form_fields.html.twig', new ContactFormConsentTwigExtension($resolver, new ContactFormConsentLabelRenderer(new IdentityTranslator(), $resolver)), $form, $translation, true);
        $link = (new Crawler($html))->filter('a');
        self::assertSame('/es/privacy', $link->attr('href'));
        self::assertSame('_blank', $link->attr('target'));
        self::assertSame('noopener', $link->attr('rel'));

        $html = $this->render('@NowoContactFormBundle/public/_form_fields.html.twig', new ContactFormConsentTwigExtension($resolver, new ContactFormConsentLabelRenderer(new IdentityTranslator(), $resolver, 'site.consent')), $form, $translation, true);
        self::assertCount(0, (new Crawler($html))->filter('a'));
    }

    private function render(string $template, ContactFormConsentTwigExtension $extension, ContactForm $contactForm, ContactFormTranslation $translation, bool $consent): string
    {
        $root  = dirname(__DIR__, 3);
        $views = new FilesystemLoader([$root . '/vendor/symfony/twig-bridge/Resources/views/Form']);
        $views->addPath($root . '/src/Resources/views', 'NowoContactFormBundle');
        $views->addPath($root . '/tests/Fixtures/templates', 'Fixtures');

        $twig = new Environment($views, ['strict_variables' => true, 'cache' => false]);
        $twig->addExtension(new TranslationExtension());
        $twig->addExtension(new FormExtension());
        $twig->addExtension(new ThemeExtension(new Theme()));
        $twig->addExtension($extension);

        $engine = new TwigRendererEngine(['form_div_layout.html.twig'], $twig);
        $twig->addRuntimeLoader(new FactoryRuntimeLoader([
            FormRenderer::class => static fn (): FormRenderer => new FormRenderer($engine),
        ]));

        $builder = Forms::createFormFactory()->createNamedBuilder('contact')->add('email', TextType::class);
        if ($consent) {
            $builder->add('gdpr_consent', CheckboxType::class, ['label' => 'I agree', 'mapped' => false]);
        }

        return $twig->render($template, [
            'form'        => $builder->getForm()->createView(),
            'contactForm' => $contactForm,
            'translation' => $translation,
        ]);
    }
}
