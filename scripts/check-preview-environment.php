<?php

require dirname(__DIR__).'/vendor/autoload.php';

$root = dirname(__DIR__);
$preview = Dotenv\Dotenv::parse(file_get_contents($root.'/.env'));
$required = [
    'APP_ENV' => 'staging',
    'APP_URL' => 'https://gotry-preview.missho.com.au',
    'SESSION_COOKIE' => 'gotry_preview_session',
    'MAIL_MAILER' => 'log',
    'DB_CONNECTION' => 'mysql',
    'APP_DEBUG' => 'false',
    'SESSION_SECURE_COOKIE' => 'true',
];
foreach ($required as $key => $value) {
    if (($preview[$key] ?? '') !== $value) {
        fwrite(STDERR, "Set {$key} to the value in .env.preview.example before deploying.\n");
        exit(1);
    }
}
if (!empty($preview['SESSION_DOMAIN']) || empty($preview['DB_DATABASE']) || str_starts_with($preview['DB_DATABASE'], 'REPLACE_')) {
    fwrite(STDERR, "Configure a separate preview database and leave SESSION_DOMAIN empty.\n");
    exit(1);
}
$livePath = dirname($root).'/gotry/.env';
if (!is_file($livePath)) {
    fwrite(STDERR, "Place this checkout beside the existing gotry folder so database isolation can be checked.\n");
    exit(1);
}
$live = Dotenv\Dotenv::parse(file_get_contents($livePath));
if (($live['DB_DATABASE'] ?? '') === $preview['DB_DATABASE']) {
    fwrite(STDERR, "Preview must use a different database from the existing GoTry site.\n");
    exit(1);
}
echo "Preview host, mail, session and database isolation checks passed.\n";
