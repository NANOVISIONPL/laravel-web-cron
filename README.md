# Laravel Web Cron

Run the Laravel scheduler over HTTP. Requires PHP 8.3+ and Laravel 13.

## Installation

```sh
composer config repositories.laravel-web-cron git https://github.com/NANOVISIONPL/laravel-web-cron.git
composer config repositories.signed-cache git https://github.com/NANOVISIONPL/signed-cache.git
composer require nanovisionpl/laravel-web-cron:dev-main nanovisionpl/signed-cache:dev-main
```

## Usage

Set `USE_WEB_CRON=true` in `.env` to enable `GET /cron`. The signed `adminTools` cookie lets you view the invocation.
