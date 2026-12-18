<?php
declare(strict_types=1);

namespace Mediatheque\Core;

use PDO;

class Database
{
    // La connexion, créée une seule fois puis réutilisée
    private static ?PDO $connexion = null;

    public static function connexion(): PDO
    {
        if (self::$connexion === null) {
            // Les paramètres sont lus dans le fichier .env, jamais écrits dans le code
            $env = parse_ini_file(__DIR__ . '/../../.env');

            $dsn = 'mysql:host=' . $env['DB_HOTE']
                . ';port=' . $env['DB_PORT']
                . ';dbname=' . $env['DB_BASE']
                . ';charset=utf8mb4';

            self::$connexion = new PDO(
                $dsn,
                $env['DB_UTILISATEUR'],
                $env['DB_MOT_DE_PASSE'],
                [
                    // Une erreur SQL devient une exception PHP
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                    // Chaque ligne arrive sous forme de tableau
                    // ['titre' => 'Dune', ...]
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
// De vraies requêtes préparées, faites par la base
PDO::ATTR_EMULATE_PREPARES => false,
]);
        }
return self::$connexion;
    }
}