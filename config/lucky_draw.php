<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Phone Number
    |--------------------------------------------------------------------------
    |
    | The single Vietnamese phone number authorized to access the admin panel.
    |
    */
    'admin_phone' => preg_replace('/\D+/', '', (string) env('ADMIN_PHONE', '0900000000')),

    /*
    |--------------------------------------------------------------------------
    | Number of Envelopes Displayed
    |--------------------------------------------------------------------------
    */
    'envelope_count' => 9,
];
