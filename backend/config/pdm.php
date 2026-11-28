<?php

/**
 * First administrator, created by `php artisan db:seed` (values come from .env).
 * Without ADMIN_PASSWORD the seeder generates a random one and prints it once.
 */
return [
    'admin_username' => env('ADMIN_USERNAME', 'admin'),
    'admin_password' => env('ADMIN_PASSWORD'),
];
