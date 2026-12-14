<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Exception;

use LogicException;

/**
 * A `nowo_contact_form.consent` route cannot produce a legal link (2.1): the route does not exist, does not take the
 * locale parameter, or generates a URL that is neither http(s) nor a same-origin path. A configuration error of the
 * host, raised when the consent is rendered and by the `cache:warmup` check.
 */
final class ContactFormConsentConfigurationException extends LogicException
{
}
