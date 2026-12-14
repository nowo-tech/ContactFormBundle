<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Tests\Unit\DependencyInjection;

use Nowo\ContactFormBundle\Consent\ContactFormConsentLabelRenderer;
use Nowo\ContactFormBundle\Consent\ContactFormConsentRoutesCacheWarmer;
use Nowo\ContactFormBundle\Consent\ContactFormLegalLinkResolver;
use Nowo\ContactFormBundle\DependencyInjection\Compiler\ContactFormOptionalServicesPass;
use Nowo\ContactFormBundle\DependencyInjection\NowoContactFormExtension;
use Nowo\ContactFormBundle\DependencyInjection\TablePrefixListener;
use Nowo\ContactFormBundle\Entity\ContactForm;
use Nowo\ContactFormBundle\EventSubscriber\ContactFormConflictListener;
use Nowo\ContactFormBundle\EventSubscriber\ContactFormEntityManagerClearSubscriber;
use Nowo\ContactFormBundle\Notification\ContactSubmissionNotifierInterface;
use Nowo\ContactFormBundle\Notification\MailerContactSubmissionNotifier;
use Nowo\ContactFormBundle\Notification\NullContactSubmissionNotifier;
use Nowo\ContactFormBundle\Repository\ContactFormFieldRepository;
use Nowo\ContactFormBundle\Repository\ContactFormRepository;
use Nowo\ContactFormBundle\Repository\ContactSubmissionRepository;
use Nowo\ContactFormBundle\Security\AllowAllContactFormAccessChecker;
use Nowo\ContactFormBundle\Security\ConfigurableContactFormAccessChecker;
use Nowo\ContactFormBundle\Security\ContactFormAccessCheckerInterface;
use Nowo\ContactFormBundle\Service\ClientResolverInterface;
use Nowo\ContactFormBundle\Service\ContactFormEntityManagerResolver;
use Nowo\ContactFormBundle\Service\ContactFormSubmissionRateLimiter;
use Nowo\ContactFormBundle\Service\DynamicContactFormBuilder;
use Nowo\ContactFormBundle\Service\IpAnonymizer;
use Nowo\ContactFormBundle\Service\SecurityClientResolver;
use Nowo\TransactionDoctrine\PrivateManager\PrivateEntityManager;
use Nowo\TransactionDoctrine\PrivateManager\PrivateEntityManagerMiddleware;
use Nowo\TransactionDoctrine\PrivateManager\PrivateManagerRegistry;
use Nowo\TransactionDoctrine\Symfony\Conflict\ConflictResponsePolicy;
use Nowo\TransactionDoctrine\WriteUnit\Dbal\CommitTrackingMiddleware;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Argument\IteratorArgument;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Reference;

#[CoversClass(NowoContactFormExtension::class)]
final class NowoContactFormExtensionTest extends TestCase
{
    public function testLoadSetsParametersAndNullNotifierByDefault(): void
    {
        $container = new ContainerBuilder();
        $extension = new NowoContactFormExtension();

        $extension->load([[
            'client_entity_class'    => 'App\\Entity\\Client',
            'client_label_property'  => 'name',
            'client_user_accessor'   => 'getClient',
            'ip_anonymization_salt'  => 'test-salt',
            'default_retention_days' => 90,
            'web_ui'                 => ['path_prefix' => '/admin/custom'],
            'notifications'          => [
                'enabled'           => false,
                'service'           => null,
                'default_recipient' => null,
                'mailer'            => [
                    'enabled' => false,
                    'from'    => 'noreply@example.com',
                    'subject' => 'Test',
                ],
            ],
        ]], $container);

        self::assertSame('App\\Entity\\Client', $container->getParameter('nowo_contact_form.client_entity_class'));
        self::assertSame(90, $container->getParameter('nowo_contact_form.default_retention_days'));
        self::assertSame('/admin/custom', $container->getParameter('nowo_contact_form.web_ui.path_prefix'));
        self::assertSame('/admin/custom', $container->getParameter('nowo_contact_form.admin_route_prefix'), 'same value under its 1.x name');
        self::assertFalse($container->hasParameter('nowo_contact_form.web_ui.css_framework'));
        self::assertFalse($container->hasParameter('nowo_contact_form.web_ui.icon_set'));
        self::assertTrue($container->hasDefinition(IpAnonymizer::class));
        self::assertSame(
            NullContactSubmissionNotifier::class,
            (string) $container->getAlias(ContactSubmissionNotifierInterface::class),
        );
        self::assertSame(
            SecurityClientResolver::class,
            (string) $container->getAlias(ClientResolverInterface::class),
        );
        self::assertTrue($container->hasParameter('nowo_contact_form.web_ui.layout_template'));
        self::assertSame(['ROLE_ADMIN'], $container->getParameter('nowo_contact_form.security.access_roles'));
        self::assertSame('', $container->getParameter('nowo_contact_form.doctrine.table_prefix'));
        self::assertSame('attribute', $container->getParameter(NowoContactFormExtension::MAPPING_TYPE_PARAMETER));
        self::assertFalse($container->hasDefinition(TablePrefixListener::class));
        self::assertSame('5M', $container->getParameter('nowo_contact_form.file_upload.max_size'));
        self::assertSame(DynamicContactFormBuilder::DEFAULT_FILE_MIME_TYPES, $container->getParameter('nowo_contact_form.file_upload.mime_types'));
    }

    public function testLoadRegistersTablePrefixListenerWhenConfigured(): void
    {
        $container = new ContainerBuilder();
        $extension = new NowoContactFormExtension();
        $extension->load([array_merge($this->baseConfig(), [
            'doctrine' => ['table_prefix' => 'cf_', 'mapping_type' => 'xml'],
        ])], $container);

        self::assertSame('cf_', $container->getParameter('nowo_contact_form.doctrine.table_prefix'));
        self::assertSame('xml', $container->getParameter(NowoContactFormExtension::MAPPING_TYPE_PARAMETER));
        self::assertTrue($container->hasDefinition(TablePrefixListener::class));
        $definition = $container->getDefinition(TablePrefixListener::class);
        self::assertSame(['cf_'], $definition->getArguments());
        self::assertTrue($definition->hasTag('doctrine.event_listener'));
    }

    public function testLoadRegistersDefaultAccessCheckerWithOptionalAuthorizationChecker(): void
    {
        // load() never sees SecurityBundle: the checker must be wired by optional reference regardless.
        foreach ([true, false] as $allowUnauthenticated) {
            $container = new ContainerBuilder();
            $extension = new NowoContactFormExtension();
            $extension->load([array_merge($this->baseConfig(), [
                'security' => [
                    'access_roles'          => ['ROLE_ADMIN'],
                    'access_checker'        => null,
                    'allow_unauthenticated' => $allowUnauthenticated,
                ],
            ])], $container);

            self::assertSame(
                NowoContactFormExtension::DEFAULT_ACCESS_CHECKER_ID,
                (string) $container->getAlias(ContactFormAccessCheckerInterface::class),
            );
            $definition = $container->getDefinition(NowoContactFormExtension::DEFAULT_ACCESS_CHECKER_ID);
            self::assertSame(ConfigurableContactFormAccessChecker::class, $definition->getClass());
            self::assertFalse($definition->isAutowired());
            self::assertSame(['ROLE_ADMIN'], $definition->getArgument('$accessRoles'));
            $reference = $definition->getArgument('$authorizationChecker');
            self::assertInstanceOf(Reference::class, $reference);
            self::assertSame('security.authorization_checker', (string) $reference);
            self::assertSame(ContainerInterface::NULL_ON_INVALID_REFERENCE, $reference->getInvalidBehavior());
        }
    }

    public function testLoadUsesCustomAccessCheckerService(): void
    {
        $container = new ContainerBuilder();
        $container->register('app.access_checker', AllowAllContactFormAccessChecker::class);

        $extension = new NowoContactFormExtension();
        $extension->load([array_merge($this->baseConfig(), [
            'security' => [
                'access_roles'          => ['ROLE_ADMIN'],
                'access_checker'        => 'app.access_checker',
                'allow_unauthenticated' => false,
            ],
        ])], $container);

        self::assertSame(
            'app.access_checker',
            (string) $container->getAlias(ContactFormAccessCheckerInterface::class),
        );
    }

    public function testLoadUsesCustomNotifierServiceWhenConfigured(): void
    {
        $container = new ContainerBuilder();
        $container->register('app.notifier', NullContactSubmissionNotifier::class);

        $extension = new NowoContactFormExtension();
        $extension->load([array_merge($this->baseConfig(), [
            'notifications' => [
                'enabled'           => true,
                'service'           => 'app.notifier',
                'default_recipient' => null,
                'mailer'            => ['enabled' => false, 'from' => 'a@b.c', 'subject' => 'S'],
            ],
        ])], $container);

        self::assertSame('app.notifier', (string) $container->getAlias(ContactSubmissionNotifierInterface::class));
    }

    public function testLoadRegistersMailerNotifierCandidateWithoutInspectingOtherBundles(): void
    {
        // load() runs on an isolated container in real apps: mailer.mailer is never visible here,
        // so the decision is deferred to ContactFormOptionalServicesPass.
        $container = new ContainerBuilder();

        $extension = new NowoContactFormExtension();
        $extension->load([array_merge($this->baseConfig(), [
            'notifications' => [
                'enabled'           => true,
                'service'           => null,
                'default_recipient' => 'admin@example.com',
                'mailer'            => [
                    'enabled' => true,
                    'from'    => 'noreply@example.com',
                    'subject' => 'New: {form}',
                ],
            ],
        ])], $container);

        self::assertTrue($container->hasDefinition(MailerContactSubmissionNotifier::class));
        $definition = $container->getDefinition(MailerContactSubmissionNotifier::class);
        self::assertTrue($definition->hasTag(ContactFormOptionalServicesPass::MAILER_NOTIFIER_TAG));
        self::assertSame('noreply@example.com', $definition->getArgument('$from'));
        self::assertSame(
            NullContactSubmissionNotifier::class,
            (string) $container->getAlias(ContactSubmissionNotifierInterface::class),
        );
    }

    public function testLoadUsesOptionalReferencesForServicesOfOtherBundles(): void
    {
        $container = new ContainerBuilder();
        (new NowoContactFormExtension())->load([$this->baseConfig()], $container);

        $cache = $container->getDefinition(ContactFormSubmissionRateLimiter::class)->getArgument(0);
        self::assertInstanceOf(Reference::class, $cache);
        self::assertSame('cache.app', (string) $cache);
        self::assertSame(ContainerInterface::NULL_ON_INVALID_REFERENCE, $cache->getInvalidBehavior());

        $tokenStorage = $container->getDefinition(SecurityClientResolver::class)->getArgument('$tokenStorage');
        self::assertInstanceOf(Reference::class, $tokenStorage);
        self::assertSame('security.token_storage', (string) $tokenStorage);
        self::assertSame(ContainerInterface::NULL_ON_INVALID_REFERENCE, $tokenStorage->getInvalidBehavior());

        // The clock fallback is left to the compiler pass so FrameworkBundle's `clock` is never replaced.
        self::assertFalse($container->hasDefinition('clock'));
    }

    public function testLoadWiresTheOptionalRateLimiterFactoryAndLengthCaps(): void
    {
        $container = new ContainerBuilder();
        (new NowoContactFormExtension())->load([array_merge($this->baseConfig(), [
            'public_submission_rate_limit' => ['limiter' => 'limiter.contact_form'],
            'public_field_max_length'      => ['text' => 120, 'textarea' => 2000],
        ])], $container);

        $limiter = $container->getDefinition(ContactFormSubmissionRateLimiter::class)->getArgument(4);
        self::assertInstanceOf(Reference::class, $limiter);
        self::assertSame('limiter.contact_form', (string) $limiter);
        self::assertSame(120, $container->getParameter('nowo_contact_form.public_field_max_length.text'));
        self::assertSame(2000, $container->getParameter('nowo_contact_form.public_field_max_length.textarea'));
    }

    public function testGetAlias(): void
    {
        self::assertSame('nowo_contact_form', (new NowoContactFormExtension())->getAlias());
    }

    public function testPrependSkipsFormKitAndUiKitWhenExtensionsMissing(): void
    {
        $container = new ContainerBuilder();
        (new NowoContactFormExtension())->prepend($container);

        self::assertSame([], $container->getExtensionConfig('nowo_form_kit'));
        self::assertSame([], $container->getExtensionConfig('nowo_ui_kit'));
    }

    public function testPrependSeedsFormKitContactFormProfileWhenHostUnset(): void
    {
        $container = new ContainerBuilder();
        $this->registerStubExtension($container, 'nowo_form_kit');

        (new NowoContactFormExtension())->prepend($container);

        $found = false;
        foreach ($container->getExtensionConfig('nowo_form_kit') as $cfg) {
            if (($cfg['css_framework'] ?? null) === 'bootstrap'
                && ($cfg['profiles']['contact_form']['alias'] ?? null) === 'contact_form'
            ) {
                $found = true;
                self::assertSame('NowoContactFormBundle', $cfg['profiles']['contact_form']['translation_domain']);
                break;
            }
        }
        self::assertTrue($found);
    }

    public function testPrependDoesNotOverrideExplicitFormKitHostConfig(): void
    {
        $container = new ContainerBuilder();
        $this->registerStubExtension($container, 'nowo_form_kit');
        $container->prependExtensionConfig('nowo_form_kit', [
            'css_framework' => 'none',
            'profiles'      => [
                'contact_form' => [
                    'alias'              => 'contact_form',
                    'translation_domain' => 'HostDomain',
                ],
            ],
        ]);

        (new NowoContactFormExtension())->prepend($container);

        foreach ($container->getExtensionConfig('nowo_form_kit') as $cfg) {
            if (($cfg['css_framework'] ?? null) === 'bootstrap') {
                self::fail('Must not re-seed css_framework when host already set it.');
            }
            if (($cfg['profiles']['contact_form']['translation_domain'] ?? null) === 'NowoContactFormBundle') {
                self::fail('Must not re-seed contact_form profile when host already defined it.');
            }
        }
        $first = $container->getExtensionConfig('nowo_form_kit')[0];
        self::assertSame('none', $first['css_framework'] ?? null);
        self::assertSame('HostDomain', $first['profiles']['contact_form']['translation_domain'] ?? null);
    }

    /**
     * 2.0: the 1.6 web_ui.css_framework / icon_set keys are gone, so nothing is copied to UiKit any more (the host sets
     * nowo_ui_kit itself).
     */
    public function testPrependNeverSeedsUiKit(): void
    {
        $container = new ContainerBuilder();
        $this->registerStubExtension($container, 'nowo_ui_kit');

        (new NowoContactFormExtension())->prepend($container);

        self::assertSame([], $container->getExtensionConfig('nowo_ui_kit'));
    }

    /**
     * 1.11 (REQ-RUNTIME-003): the conflict answer follows transaction-doctrine's policy service by default (optional
     * reference), the bundle's options win when set; the commit-tracking middleware is tagged for every connection.
     */
    public function testTheConflictAnswerIsRegistered(): void
    {
        $container = new ContainerBuilder();
        (new NowoContactFormExtension())->load([$this->baseConfig()], $container);

        $listener = $container->getDefinition(ContactFormConflictListener::class);
        $policy   = $listener->getArgument(0);
        self::assertInstanceOf(Reference::class, $policy);
        self::assertSame(ConflictResponsePolicy::class, (string) $policy);
        self::assertSame(ContainerInterface::NULL_ON_INVALID_REFERENCE, $policy->getInvalidBehavior());
        self::assertSame(NowoContactFormExtension::COMMIT_LEDGER_SERVICE, (string) $listener->getArgument(1));
        self::assertSame([
            ['event' => 'kernel.request', 'method' => 'onRequest', 'priority' => ContactFormConflictListener::REQUEST_PRIORITY],
            ['event' => 'kernel.exception', 'method' => 'onException', 'priority' => ContactFormConflictListener::PRIORITY],
        ], $listener->getTag('kernel.event_listener'));

        $middleware = $container->getDefinition(NowoContactFormExtension::COMMIT_TRACKING_MIDDLEWARE);
        self::assertSame(CommitTrackingMiddleware::class, $middleware->getClass());
        self::assertSame([[]], $middleware->getTag('doctrine.middleware'), 'scoped by ContactFormCommitTrackingPass');
        self::assertSame('bundle', $container->getParameter(NowoContactFormExtension::COMMIT_TRACKING_PARAMETER));

        $container = new ContainerBuilder();
        (new NowoContactFormExtension())->load([$this->baseConfig() + ['conflict_response' => ['commit_tracking' => 'off']]], $container);
        self::assertFalse($container->hasDefinition(NowoContactFormExtension::COMMIT_TRACKING_MIDDLEWARE), 'off: no middleware');
        self::assertFalse($container->hasDefinition(NowoContactFormExtension::COMMIT_LEDGER_SERVICE));
        self::assertNull($container->getDefinition(ContactFormConflictListener::class)->getArgument(1));

        $container = new ContainerBuilder();
        (new NowoContactFormExtension())->load([$this->baseConfig() + ['conflict_response' => ['status' => 503]]], $container);
        $policy = $container->getDefinition(ContactFormConflictListener::class)->getArgument(0);
        self::assertInstanceOf(Definition::class, $policy);
        self::assertSame([503, ConflictResponsePolicy::DEFAULT_RETRY_AFTER], $policy->getArguments());

        $container = new ContainerBuilder();
        (new NowoContactFormExtension())->load([$this->baseConfig() + ['conflict_response' => ['retry_after' => 5]]], $container);
        $policy = $container->getDefinition(ContactFormConflictListener::class)->getArgument(0);
        self::assertInstanceOf(Definition::class, $policy);
        self::assertSame([ConflictResponsePolicy::STATUS_CONFLICT, 5], $policy->getArguments());
    }

    /**
     * 2.0: load() always registers the private manager (transaction-doctrine's kit) and records the deprecated setting
     * (null or true); ContactFormPrivateEntityManagerPass removes the kit again for a dedicated manager (it knows the
     * default manager's name). The repositories and the resolver get the private registry; the boundaries reset the
     * private manager. Nothing of the 1.x host mode (reporter, notices) is registered.
     */
    #[IgnoreDeprecations]
    public function testLoadWiresThePrivateManagerForEverySetup(): void
    {
        $this->expectUserDeprecationMessage('Since nowo-tech/contact-form-bundle 2.0: The "nowo_contact_form.doctrine.private_entity_manager" option has no effect since 2.0 without a dedicated doctrine.entity_manager (the private entity manager is then the only mode): remove it. With a dedicated doctrine.entity_manager, true still selects the private manager on it and removing the key switches that manager to direct flushing (your pending changes on it are flushed too), so keep it until 3.0 unless you want that. The key is removed in 3.0.');

        foreach ([[[], null, ''], [['private_entity_manager' => true], true, ''], [['entity_manager' => 'contact_form'], null, 'contact_form']] as [$doctrine, $setting, $source]) {
            $container = new ContainerBuilder();
            (new NowoContactFormExtension())->load([array_merge($this->baseConfig(), ['doctrine' => $doctrine])], $container);

            self::assertSame($setting, $container->getParameter(NowoContactFormExtension::PRIVATE_ENTITY_MANAGER_SETTING_PARAMETER));
            self::assertTrue($container->getParameter(NowoContactFormExtension::PRIVATE_ENTITY_MANAGER_PARAMETER), 'decided again by the pass');
            self::assertSame($source, $container->getParameter(NowoContactFormExtension::PRIVATE_SOURCE_MANAGER_PARAMETER), 'resolved by the pass');
            self::assertFalse($container->hasDefinition('Nowo\\ContactFormBundle\\Doctrine\\ContactFormHostFlushReporter'));

            $private = $container->getDefinition(NowoContactFormExtension::PRIVATE_ENTITY_MANAGER_SERVICE);
            self::assertSame(PrivateEntityManager::class, $private->getClass());
            self::assertTrue($private->hasTag(PrivateEntityManager::TAG));
            self::assertSame([['method' => 'reset']], $private->getTag('kernel.reset'));
            self::assertSame('doctrine', (string) $private->getArgument(0));
            self::assertSame('%' . NowoContactFormExtension::PRIVATE_SOURCE_MANAGER_PARAMETER . '%', $private->getArgument(1));
            self::assertSame(ContactForm::class, $private->getArgument(2));
            self::assertSame(NowoContactFormExtension::BUNDLE_NAME, $private->getArgument(3));

            $registry = $container->getDefinition(NowoContactFormExtension::PRIVATE_REGISTRY_SERVICE);
            self::assertSame(PrivateManagerRegistry::class, $registry->getClass());
            self::assertSame(NowoContactFormExtension::OWN_NAMESPACES, $registry->getArgument(2));

            $middleware = $container->getDefinition(NowoContactFormExtension::PRIVATE_MIDDLEWARE_SERVICE);
            self::assertSame(PrivateEntityManagerMiddleware::class, $middleware->getClass());
            self::assertFalse($middleware->hasTag('doctrine.middleware'), 'tagged by ContactFormPrivateEntityManagerPass');

            foreach ([ContactFormRepository::class, ContactFormFieldRepository::class, ContactSubmissionRepository::class, ContactFormEntityManagerResolver::class] as $id) {
                self::assertSame(NowoContactFormExtension::PRIVATE_REGISTRY_SERVICE, (string) $container->getDefinition($id)->getArgument('$registry'), $id);
            }

            $resettables = $container->getDefinition(ContactFormEntityManagerClearSubscriber::class)->getArgument('$resettables');
            self::assertInstanceOf(IteratorArgument::class, $resettables);
            self::assertSame([NowoContactFormExtension::PRIVATE_ENTITY_MANAGER_SERVICE], array_map(strval(...), $resettables->getValues()));
        }
    }

    /**
     * 2.1 (CF-LEGAL): consent options reach the resolver and the label renderer; the cache:warmup route check exists
     * only when a route is configured.
     */
    public function testConsentWiring(): void
    {
        $container = new ContainerBuilder();
        (new NowoContactFormExtension())->load([$this->baseConfig()], $container);

        self::assertSame(['privacy_route' => null, 'terms_route' => null, 'route_locale_parameter' => '_locale', 'label_key' => null, 'label_domain' => 'messages'], $container->getParameter('nowo_contact_form.consent'));
        self::assertFalse($container->hasDefinition(ContactFormConsentRoutesCacheWarmer::class));
        $resolver = $container->getDefinition(ContactFormLegalLinkResolver::class);
        self::assertNull($resolver->getArgument('$privacyRoute'));
        self::assertNull($resolver->getArgument('$termsRoute'));
        self::assertSame('_locale', $resolver->getArgument('$routeLocaleParameter'));
        $router = $resolver->getArgument('$urlGenerator');
        self::assertInstanceOf(Reference::class, $router);
        self::assertSame('router', (string) $router);
        self::assertSame(ContainerInterface::NULL_ON_INVALID_REFERENCE, $router->getInvalidBehavior());
        self::assertNull($container->getDefinition(ContactFormConsentLabelRenderer::class)->getArgument('$labelKey'));
        self::assertSame('messages', $container->getDefinition(ContactFormConsentLabelRenderer::class)->getArgument('$labelDomain'));

        $container = new ContainerBuilder();
        (new NowoContactFormExtension())->load([$this->baseConfig() + ['consent' => [
            'terms_route'            => 'legal_terms',
            'route_locale_parameter' => 'lang',
            'label_key'              => 'site.contact.consent_label',
        ]]], $container);

        self::assertSame('legal_terms', $container->getDefinition(ContactFormLegalLinkResolver::class)->getArgument('$termsRoute'));
        self::assertSame('site.contact.consent_label', $container->getDefinition(ContactFormConsentLabelRenderer::class)->getArgument('$labelKey'));
        $warmer = $container->getDefinition(ContactFormConsentRoutesCacheWarmer::class);
        self::assertSame(['legal_terms'], $warmer->getArgument('$routes'));
        self::assertSame('lang', $warmer->getArgument('$routeLocaleParameter'));
        self::assertSame('router', (string) $warmer->getArgument('$router'));
    }

    /**
     * @return array<string, mixed>
     */
    private function baseConfig(): array
    {
        return [
            'client_entity_class'    => null,
            'client_label_property'  => 'email',
            'client_user_accessor'   => null,
            'ip_anonymization_salt'  => 'salt',
            'default_retention_days' => 365,
        ];
    }

    private function registerStubExtension(ContainerBuilder $container, string $alias): void
    {
        $container->registerExtension(new class($alias) extends Extension {
            public function __construct(private readonly string $aliasName)
            {
            }

            public function getAlias(): string
            {
                return $this->aliasName;
            }

            public function load(array $configs, ContainerBuilder $container): void
            {
            }
        });
    }
}
