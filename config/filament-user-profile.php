<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Avatar Upload Settings
    |--------------------------------------------------------------------------
    */
    'avatar' => [
        'enabled' => true,
        'column' => 'profile_photo_path',
        'disk' => 'public',
        'directory' => 'uploads/users_profile_photos',
        'max_size_kb' => 2048,
        'image_editor' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Phone Field Settings
    |--------------------------------------------------------------------------
    */
    'phone' => [
        'enabled' => true,
        'column' => 'phone',
    ],

    /*
    |--------------------------------------------------------------------------
    | Account Status Card Settings
    |--------------------------------------------------------------------------
    */
    'account_status' => [
        'enabled' => true,
        'column' => 'is_active',
        'show_joined_at' => true,
        'show_user_id' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Security & 2FA Sections
    |--------------------------------------------------------------------------
    */
    'password_section' => [
        'enabled' => true,
        'collapsed' => true,
    ],

    'two_factor_section' => [
        'enabled' => true,
        'collapsed' => true,
    ],
];
