# OctopushSMSBundle

Integrates the [Octopush SMS API client](https://github.com/octopush/Octopush-SMS-API-PHP) with Symfony.

## Installation

The recommended way to install OctopushSMSBundle is through composer:

```bash
$ composer require octopush/sms-bundle
```

Requires PHP 8.1 or later and Symfony 5.4, 6.4, 7.4 or 8.x.

Then enable it in `config/bundles.php` (Symfony Flex does it for you):

```php
<?php

return [
    // ...
    Octopush\Bundle\SMSBundle\OctopushSMSBundle::class => ['all' => true],
];
```

## Configuration

```yaml
# config/packages/octopush_sms.yaml
octopush_sms:
    user_login: '%env(OCTOPUSH_USER_LOGIN)%'
    api_key: '%env(OCTOPUSH_API_KEY)%'
    # optional, Guzzle request options
    http_options:
        timeout: 10
```

## Usage

Inject the client by its class (autowiring):

```php
<?php

use Octopush\Client;
use Octopush\Request\GetCreditRequest;

final class CreditChecker
{
    public function __construct(private Client $octopush)
    {
    }

    public function credit(): array
    {
        return $this->octopush->send(new GetCreditRequest());
    }
}
```

The service is also public under the id `octopush_sms.api.client`.

## Tests

```bash
$ composer install
$ composer test
```

For more information about using the client, check [Octopush SMS API](https://github.com/octopush/Octopush-SMS-API-PHP).
