<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Tests\Integration\Consent;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Doctrine\Persistence\ManagerRegistry;
use Nowo\ContactFormBundle\Consent\ContactFormConsentRoutesCacheWarmer;
use Nowo\ContactFormBundle\Entity\ContactForm;
use Nowo\ContactFormBundle\Entity\ContactFormTranslation;
use Nowo\ContactFormBundle\Exception\ContactFormConsentConfigurationException;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Filesystem\Filesystem;

/**
 * 2.1 (CF-LEGAL) end to end on the kit's public page: the consent sentence of `consent.label_key` with both legal links
 * for the request locale, the separate link following `consent.privacy_route`, and a missing route failing loud.
 */
#[CoversNothing]
final class ConsentLegalLinksTest extends TestCase
{
    public function testConsentSentenceCarriesBothLinksForTheRequestLocale(): void
    {
        $this->withKernel('routes', function (KernelBrowser $client, ContainerInterface $container): void {
            $this->seed($container);

            $client->request('GET', '/es/contact/support');
            self::assertSame(200, $client->getResponse()->getStatusCode());
            $label = $client->getCrawler()->filter('label[for="form_gdpr_consent"]');
            self::assertStringContainsString('Acepto el tratamiento de mis datos. He leído la política de privacidad y los términos de uso.', $label->text());
            $links = $label->filter('a');
            self::assertSame(['/es/legal/privacy', '/es/legal/terms'], $links->each(static fn (Crawler $a): string => (string) $a->attr('href')));
            self::assertSame(['política de privacidad', 'términos de uso'], $links->each(static fn (Crawler $a): string => $a->text()));
            self::assertSame(['_blank', '_blank'], $links->each(static fn (Crawler $a): string => (string) $a->attr('target')));
            self::assertSame(['noopener', 'noopener'], $links->each(static fn (Crawler $a): string => (string) $a->attr('rel')));
            self::assertCount(0, $client->getCrawler()->filter('[data-testid="contact-form-public"] p a'), 'no separate privacy link');

            // The host sentence's own markup is text; the form only has an English translation (fallback), the links
            // still follow the request locale.
            $client->request('GET', '/en/contact/support');
            $label = $client->getCrawler()->filter('label[for="form_gdpr_consent"]');
            self::assertSame(['/en/legal/privacy', '/en/legal/terms'], $label->filter('a')->each(static fn (Crawler $a): string => (string) $a->attr('href')));
            self::assertCount(0, $label->filter('em'));
            self::assertStringContainsString('I accept the <em>processing</em> of my data.', $label->text(), 'the host markup is shown as text');
        });
    }

    /**
     * Without label_key the 2.0 separate link stays, now from the route; a locale the route refuses (fr) falls back to
     * the translation URL, then to the form URL.
     */
    public function testSeparateLinkFollowsTheRouteThenTheStoredUrls(): void
    {
        $this->withKernel('routes-only', function (KernelBrowser $client, ContainerInterface $container): void {
            $this->seed($container);

            $client->request('GET', '/es/contact/support');
            self::assertSame('/es/legal/privacy', $client->getCrawler()->filter('[data-testid="contact-form-public"] p a')->attr('href'));

            $client->request('GET', '/fr/contact/support');
            self::assertSame('https://example.com/fr/confidentialite', $client->getCrawler()->filter('[data-testid="contact-form-public"] p a')->attr('href'));

            $client->request('GET', '/de/contact/support');
            self::assertSame('https://example.com/privacy', $client->getCrawler()->filter('[data-testid="contact-form-public"] p a')->attr('href'));

            $warmer = $container->get(ContactFormConsentRoutesCacheWarmer::class);
            self::assertInstanceOf(ContactFormConsentRoutesCacheWarmer::class, $warmer);
            self::assertSame([], $warmer->warmUp(sys_get_temp_dir()));
        });
    }

    public function testMissingRouteFailsLoud(): void
    {
        $this->withKernel('missing-route', function (KernelBrowser $client, ContainerInterface $container): void {
            $this->seed($container);

            $warmer = $container->get(ContactFormConsentRoutesCacheWarmer::class);
            self::assertInstanceOf(ContactFormConsentRoutesCacheWarmer::class, $warmer);

            try {
                $warmer->warmUp(sys_get_temp_dir());
                self::fail('cache:warmup must refuse a missing consent route.');
            } catch (ContactFormConsentConfigurationException $exception) {
                self::assertStringContainsString('route "legal_cookies" does not exist', $exception->getMessage());
            }

            $client->request('GET', '/en/contact/support');
            self::assertSame(500, $client->getResponse()->getStatusCode());
        });
    }

    /**
     * @param callable(KernelBrowser, ContainerInterface): void $test
     */
    private function withKernel(string $variant, callable $test): void
    {
        $kernel = new ConsentKernel($variant);
        $fs     = new Filesystem();
        $fs->remove($kernel->baseDir());
        $kernel->boot();

        try {
            $container = $kernel->getContainer()->get('test.service_container');
            self::assertInstanceOf(ContainerInterface::class, $container);
            $client = new KernelBrowser($kernel);
            $client->disableReboot();
            $test($client, $container);
        } finally {
            $kernel->shutdown();
            $fs->remove($kernel->baseDir());
        }
    }

    private function seed(ContainerInterface $container): void
    {
        $doctrine = $container->get('doctrine');
        self::assertInstanceOf(ManagerRegistry::class, $doctrine);
        $em = $doctrine->getManager();
        self::assertInstanceOf(EntityManagerInterface::class, $em);
        (new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());

        $form = (new ContactForm())
            ->setName('Support')
            ->setSlug('support')
            ->setEnabled(true)
            ->setRequireConsent(true)
            ->setPrivacyPolicyUrl('https://example.com/privacy')
            ->addTranslation((new ContactFormTranslation())->setLocale('en')->setTitle('Contact us')->setPrivacyPolicyText('Privacy policy'))
            ->addTranslation((new ContactFormTranslation())->setLocale('fr')->setTitle('Contact')->setPrivacyPolicyText('Confidentialité')->setPrivacyPolicyUrl('https://example.com/fr/confidentialite'));

        $em->persist($form);
        $em->flush();
    }
}
