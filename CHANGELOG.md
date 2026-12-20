# Changelog

## 3.0.0

- Works again: the service now builds `Octopush\Client` (the `Octopush\Api\Client` class no longer exists since octopush/sms-api 2.0), and requires octopush/sms-api ^2.1.
- PHP 8.1 or later and Symfony 5.4, 6.4, 7.4 or 8.x are required; older Symfony versions are no longer supported.
- The client can be autowired by its class `Octopush\Client`.
- New optional `http_options` setting, passed to the client as Guzzle request options.
- PHPUnit tests and a GitHub Actions workflow.
