<?php

return [
    'route' => '/cron',
    'authorizer' => null,
    'request_log_attribute' => 'log_request_id',
    'compatibility_cookie' => [
        'name' => 'AuthUserName',
        'value' => 'cron',
    ],
    'report_cookie' => [
        'name' => 'adminTools',
        'max_age_seconds' => 48 * 3600,
    ],
];
