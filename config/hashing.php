<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Hash Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default hash driver that will be used to hash
    | passwords for your application. By default, the bcrypt algorithm is
    | used; however, you remain free to modify this option if you wish.
    |
    | Supported: "bcrypt", "argon", "argon2id"
    |
    */

    'driver' => env('HASH_DRIVER', 'argon2id'), // ⚠️ UBAH DEFAULT KE ARGON2ID

    /*
    |--------------------------------------------------------------------------
    | Bcrypt Options
    |--------------------------------------------------------------------------
    |
    | Here you may specify the configuration options that should be used when
    | passwords are hashed using the Bcrypt algorithm. This will allow you
    | to control the amount of time it takes to hash the given password.
    |
    */

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12), // ⚠️ UBAH KE 12 (15 terlalu berat)
        'verify' => env('HASH_VERIFY', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Argon Options
    |--------------------------------------------------------------------------
    |
    | Here you may specify the configuration options that should be used when
    | passwords are hashed using the Argon algorithm. These will allow you
    | to control the amount of time it takes to hash the given password.
    |
    */

    'argon' => [
        'memory' => env('ARGON_MEMORY', 65536), // 64 MB
        'threads' => env('ARGON_THREADS', 1),
        'time' => env('ARGON_TIME', 4),         // 4 iterations
        'verify' => env('HASH_VERIFY', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Argon2id Options (SPECIAL RECOMMENDED)
    |--------------------------------------------------------------------------
    |
    | Argon2id adalah varian hybrid yang menggabungkan Argon2d dan Argon2i.
    | Ini memberikan perlindungan terhadap side-channel attacks dan GPU-based
    | attacks. Direkomendasikan oleh OWASP untuk password hashing.
    |
    */

    'argon2id' => [
        'memory' => env('ARGON_MEMORY', 65536),  // 64 MB (bisa naikkan ke 131072 untuk production)
        'threads' => env('ARGON_THREADS', 1),
        'time' => env('ARGON_TIME', 4),          // 4 iterations (bisa naikkan ke 5-6 untuk extra security)
        'verify' => env('HASH_VERIFY', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Rehash On Login
    |--------------------------------------------------------------------------
    |
    | Setting this option to true will tell Laravel to automatically rehash
    | the user's password during login if the configured work factor for
    | the algorithm has changed, allowing graceful upgrades of hashes.
    |
    */

    'rehash_on_login' => true,

];