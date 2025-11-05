<?php
/**
 * PayPal Setting & API Credentials
 * Created by Raza Mehdi <srmk@outlook.com>.
 */

 return [
    'mode'    => env('PAYPAL_MODE', 'sandbox'), // Can be 'sandbox' or 'live'. 
    
    'sandbox' => [
        'client_id'         => env('PAYPAL_SANDBOX_CLIENT_ID', 'ASefd6slDZkACh6CIGUiKoojDRJ3t_5ZCxKns0bofQ6Dg44StwXeObOoUA7g-vDaC9xKzH9RttrsV5Az'),
        'client_secret'     => env('PAYPAL_SANDBOX_CLIENT_SECRET', 'EBeeuYdHPj1AjeFV1WywFq5SDyFNjPi-1ksAtNaFbVaOFZLJQ-WDDheY_m59fQpSyD0a9EnUvVytaDPO'),
        'app_id'            => '',
    ],
    
    'live' => [
        'client_id'         => env('PAYPAL_LIVE_CLIENT_ID', ''),
        'client_secret'     => env('PAYPAL_LIVE_CLIENT_SECRET', ''),
        'app_id'            => '',
    ],

    'payment_action' => 'Sale',
    'currency'       => 'EUR',
    'notify_url'     => '', 
    'locale'         => '', 
    'validate_ssl'   => true,
];
