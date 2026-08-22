<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default SMS Gateway
    |--------------------------------------------------------------------------
    |
    | This is the default gateway that will be used for sending messages
    | if no other gateway is specified or active in the database.
    |
    */
    'default_gateway' => env('MESSTO_DEFAULT_GATEWAY', 'melipayamak'),

    /*
    |--------------------------------------------------------------------------
    | Failover Chain
    |--------------------------------------------------------------------------
    |
    | Order of drivers to try in case of failure. If empty, uses active DB
    | gateways or default driver.
    |
    */
    'failover_chain' => [
        // 'melipayamak',
        // 'kavenegar',
        // 'smsir',
    ],

    /*
    |--------------------------------------------------------------------------
    | Gateways Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure the settings for each SMS gateway.
    | Priority: Admin Panel (DB) > ENV > Config File
    |
    */
    'gateways' => [
        'melipayamak' => [
            'username' => env('MESSTO_MELIPAYAMAK_USERNAME'),
            'password' => env('MESSTO_MELIPAYAMAK_PASSWORD'),
            'from' => env('MESSTO_MELIPAYAMAK_FROM'),
            'otp_pattern_id' => env('MESSTO_MELIPAYAMAK_OTP_PATTERN_ID'),
        ],
        'kavenegar' => [
            'api_key' => env('MESSTO_KAVENEGAR_API_KEY'),
            'from' => env('MESSTO_KAVENEGAR_FROM'),
            'otp_template' => env('MESSTO_KAVENEGAR_OTP_TEMPLATE'),
        ],
        'farazsms' => [
            'username' => env('MESSTO_FARAZSMS_USERNAME'),
            'password' => env('MESSTO_FARAZSMS_PASSWORD'),
            'from' => env('MESSTO_FARAZSMS_FROM'),
            'otp_pattern_code' => env('MESSTO_FARAZSMS_OTP_PATTERN_CODE'),
        ],
        'ghasedak' => [
            'api_key' => env('MESSTO_GHASEDAK_API_KEY'),
            'from' => env('MESSTO_GHASEDAK_FROM'),
            'otp_template' => env('MESSTO_GHASEDAK_OTP_TEMPLATE'),
        ],
        'smsir' => [
            'api_key' => env('MESSTO_SMSIR_API_KEY'),
            'from' => env('MESSTO_SMSIR_FROM'),
            'otp_template_id' => env('MESSTO_SMSIR_OTP_TEMPLATE_ID'),
        ],
        'twilio' => [
            'account_sid' => env('MESSTO_TWILIO_ACCOUNT_SID'),
            'auth_token' => env('MESSTO_TWILIO_AUTH_TOKEN'),
            'from' => env('MESSTO_TWILIO_FROM'),
        ],
        'vonage' => [
            'api_key' => env('MESSTO_VONAGE_API_KEY'),
            'api_secret' => env('MESSTO_VONAGE_API_SECRET'),
            'from' => env('MESSTO_VONAGE_FROM'),
        ],
        'log' => [],
    ],
];
