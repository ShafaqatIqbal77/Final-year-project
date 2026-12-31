<?php
/**
 * Environment config — reads settings from environment variables.
 * Copy backend/.env.example to configure your environment.
 * Optional: MYSQL_UNIX_SOCKET env overrides auto fallback (e.g. Linux socket path).
 */
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => 3306,
        'name' => getenv('DB_NAME') ?: 'cms_college',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
        'charset' => 'utf8mb4',
    ],
    /** React dev server; production: your domain */
    'cors_origin' => getenv('CORS_ORIGIN') ?: 'http://localhost:5173',
    'session_name' => 'CMSSESSID',
    'upload_dir' => __DIR__ . '/uploads',
    'upload_public_path' => '/CMS/backend/uploads',
    'debug' => filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN),
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'user' => getenv('SMTP_USER') !== false ? getenv('SMTP_USER') : '',
        'pass' => getenv('SMTP_PASS') !== false ? getenv('SMTP_PASS') : '',
        'from_name' => 'College Management System',
    ],
];
