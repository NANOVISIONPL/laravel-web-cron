<?php

return [
    'enabled' => env('USE_WEB_CRON', false) === true,
    'route' => '/cron',
    'request_log_attribute' => 'log_request_id',
    'compatibility_cookie' => [
        'name' => 'AuthUserName',
        'value' => 'cron',
    ],
    'report_cookie' => [
        'name' => env('ADMIN_TOOLS_COOKIE_NAME', 'adminTools'),
        'max_age_seconds' => 48 * 3600,
    ],
];
