<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Database;

$pdo = Database::connexion();

echo $pdo->query('SELECT COUNT(*) FROM documents')->fetchColumn() . ' documents dans la base', PHP_EOL;
echo $pdo->query('SELECT titre FROM documents WHERE id = 3')->fetchColumn(), PHP_EOL;