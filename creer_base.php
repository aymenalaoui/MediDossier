<?php
// Crée les bases MySQL indiquées dans .env (utilisé par installer.bat).
$env = [];
foreach (file(__DIR__.'/.env', FILE_IGNORE_NEW_LINES) as $ligne) {
    if (preg_match('/^(DB_\w+)=(.*)$/', $ligne, $m)) {
        $env[$m[1]] = trim($m[2], " \"'");
    }
}
try {
    $pdo = new PDO("mysql:host={$env['DB_HOST']};port={$env['DB_PORT']}", $env['DB_USERNAME'], $env['DB_PASSWORD'] ?? '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    foreach ([$env['DB_DATABASE'], 'dossiers_test'] as $base) {
        $pdo->exec('CREATE DATABASE IF NOT EXISTS `'.str_replace('`', '', $base).'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    }
    echo "Bases de donnees pretes.\n";
} catch (PDOException $e) {
    fwrite(STDERR, "Connexion MySQL impossible : {$e->getMessage()}\nDemarrez MySQL (XAMPP) et verifiez le fichier .env.\n");
    exit(1);
}
