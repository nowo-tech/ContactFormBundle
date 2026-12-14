<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Tests\Integration\Consent;

use Nowo\ContactFormBundle\Tests\Integration\TestKernel;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

use function dirname;
use function getmypid;
use function sys_get_temp_dir;

/**
 * Host kernel of the 2.1 consent options (CF-LEGAL): legal pages at /{_locale}/legal/privacy and /{_locale}/legal/terms
 * and a host consent sentence in its own `messages` domain.
 *
 * - `routes`: privacy_route + terms_route + label_key (the podologiapriego-web adoption);
 * - `routes-only`: privacy_route only, no label_key (the separate link follows the request locale);
 * - `missing-route`: privacy_route names a route the host does not have.
 */
final class ConsentKernel extends TestKernel
{
    public function __construct(private readonly string $variant)
    {
        parent::__construct('test', false);
    }

    public function getProjectDir(): string
    {
        return dirname(__DIR__, 3);
    }

    public function getCacheDir(): string
    {
        return $this->baseDir() . '/cache';
    }

    public function getLogDir(): string
    {
        return $this->baseDir() . '/log';
    }

    public function baseDir(): string
    {
        return sys_get_temp_dir() . '/nowo_contact_form_consent/' . getmypid() . '/' . $this->variant;
    }

    protected function configureContainer(ContainerBuilder $container): void
    {
        parent::configureContainer($container);

        // Strict requirements on every Symfony version (its default for non-debug kernels differs between 7.4 and 8.x):
        // the fallback of a locale the route refuses is what the tests check.
        $container->loadFromExtension('framework', [
            'translator' => ['paths' => [__DIR__ . '/translations']],
            'router'     => ['strict_requirements' => true],
        ]);
    }

    protected function doctrineConfig(string $databasePath): array
    {
        return [
            'dbal' => ['url' => 'sqlite:///' . $this->baseDir() . '/db.sqlite'],
            'orm'  => ['naming_strategy' => 'doctrine.orm.naming_strategy.underscore_number_aware'],
        ];
    }

    protected function contactFormConfig(): array
    {
        return ['consent' => match ($this->variant) {
            'routes' => [
                'privacy_route' => 'legal_privacy',
                'terms_route'   => 'legal_terms',
                'label_key'     => 'site.contact.consent_label',
            ],
            'routes-only'   => ['privacy_route' => 'legal_privacy'],
            'missing-route' => ['privacy_route' => 'legal_cookies'],
            default         => [],
        }];
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        parent::configureRoutes($routes);

        $routes->add('legal_privacy', '/{_locale}/legal/privacy')->requirements(['_locale' => 'en|es']);
        $routes->add('legal_terms', '/{_locale}/legal/terms')->requirements(['_locale' => 'en|es']);
    }
}
