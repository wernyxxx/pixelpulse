<?php
declare(strict_types=1);

// Valorile implicite sunt cele din XAMPP (utilizator root, fără parolă).
// Pot fi suprascrise prin variabile de mediu (DB_HOST, DB_NAME, DB_USER, DB_PASS).
return [
    'db' => [
        'host'    => getenv('DB_HOST') ?: '127.0.0.1',
        'port'    => (int) (getenv('DB_PORT') ?: 3306),
        'name'    => getenv('DB_NAME') ?: 'pixelpulse',
        'user'    => getenv('DB_USER') ?: 'root',
        'pass'    => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
        'charset' => 'utf8mb4',
    ],
    // Adresa aplicației Angular (ng serve), pentru CORS
    'cors_origin' => getenv('CORS_ORIGIN') ?: 'http://localhost:4200',
    // Dacă rulezi sub Apache într-un subfolder, pune aici prefixul, ex. '/pixelpulse-api/public'
    'base_path' => getenv('BASE_PATH') ?: '',
    // true = răspunsurile de eroare 500 includ mesajul excepției (doar pentru dezvoltare)
    'debug' => filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN),
];
