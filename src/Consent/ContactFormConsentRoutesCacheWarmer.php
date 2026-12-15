<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Consent;

use Nowo\ContactFormBundle\Exception\ContactFormConsentConfigurationException;
use Symfony\Component\HttpKernel\CacheWarmer\CacheWarmerInterface;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouterInterface;

use function array_diff;
use function array_keys;
use function implode;
use function in_array;
use function sprintf;

/**
 * `cache:warmup` check of `consent.privacy_route` / `consent.terms_route` (2.1): each configured route must exist and,
 * unless `consent.route_locale_parameter` is null, carry that parameter in its path or host, and must not need any other parameter without a default (ZJX-L1: such a route
 * would answer 500 when the consent is rendered). Fails the warmup (the
 * deploy) instead of the first public page. Routes are loaded by the routing component after the container is built,
 * so this is the earliest point the kit can check them. Registered only when a route is configured.
 */
final readonly class ContactFormConsentRoutesCacheWarmer implements CacheWarmerInterface
{
    /**
     * @param list<string> $routes
     */
    public function __construct(
        private RouterInterface $router,
        private array $routes,
        private ?string $routeLocaleParameter,
    ) {
    }

    public function isOptional(): bool
    {
        return true;
    }

    /**
     * @return list<string>
     */
    public function warmUp(string $cacheDir, ?string $buildDir = null): array
    {
        $collection = $this->router->getRouteCollection();

        foreach ($this->routes as $name) {
            $route = $collection->get($name);

            if (!$route instanceof Route) {
                throw new ContactFormConsentConfigurationException(sprintf('nowo_contact_form.consent route "%s" does not exist.', $name));
            }

            if ($this->routeLocaleParameter !== null && !in_array($this->routeLocaleParameter, $route->compile()->getVariables(), true)) {
                throw new ContactFormConsentConfigurationException(sprintf('nowo_contact_form.consent route "%s" (%s) does not take the "%s" parameter in its path or host: add it, set consent.route_locale_parameter to the parameter it takes, or to null for a route without a locale.', $name, $route->getPath(), $this->routeLocaleParameter));
            }

            $compiled = $route->compile()->getVariables();
            $extra    = array_diff($compiled, array_keys($route->getDefaults()), $this->routeLocaleParameter === null ? [] : [$this->routeLocaleParameter]);

            if ($extra !== []) {
                throw new ContactFormConsentConfigurationException(sprintf('nowo_contact_form.consent route "%s" (%s) needs the parameter(s) "%s" without a default, but the kit passes only the locale: give them a default or use a route that takes none.', $name, $route->getPath(), implode('", "', $extra)));
            }
        }

        return [];
    }
}
