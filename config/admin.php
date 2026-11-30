<?php

$rawHash = env('ADMIN_PASSWORD_HASH');
$cleanHash = is_string($rawHash) ? trim($rawHash, "'\" ") : '';

$rawPlain = env('ADMIN_PASSWORD');
$cleanPlain = is_string($rawPlain) ? trim($rawPlain, "'\" ") : '';

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Password Hash
    |--------------------------------------------------------------------------
    |
    | Nilai ini adalah bcrypt hash dari password admin.
    | Untuk mengganti password, generate hash baru dengan:
    |   php -r "echo password_hash('password_baru', PASSWORD_BCRYPT);"
    | Lalu simpan hasilnya ke .env sebagai ADMIN_PASSWORD_HASH.
    |
    */

    'password' => $cleanPlain !== '' ? $cleanPlain : 'onlyadmincangetin',

    'password_hash' => $cleanHash !== '' ? $cleanHash : '$2y$10$1aQOwGwmRXFondBMCYfL9.9waHaUfoiY.xQbj6KvLexVtQ9iaxKvm',

];
