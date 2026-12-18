# Paydia CI3 Helpers

Reusable helper functions for CodeIgniter 3 applications, distributed as a Composer package.

## Install

Add the package to your application's `composer.json`:

```sh
composer require paydia/paydia-helper-php
```

Composer installs this package under `vendor/paydia/paydia-helper-php` and loads its helper functions through the package's `autoload.files` configuration.

## `kibana_log`

Call `kibana_log()` from a CodeIgniter 3 request after the framework has initialized:

```php
kibana_log('payment created', array(
    'payment_id' => $paymentId,
    'status' => 'success',
));
```

The function writes one JSON object per line to standard output. It normalizes spaces in the topic to underscores, includes `$CI->xFollowId` as `x-follow-id` when available, and merges array content into the message.

For applications that do not use Composer's generated autoloader, include `src/kibana_log_helper.php` manually after CodeIgniter is initialized.
