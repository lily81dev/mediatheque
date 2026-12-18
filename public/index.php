<?php
declare(strict_types=1);


// La seule porte d'entrée du site : toutes les demandes du navigateur arrivent ici.
require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Router;

$router = new Router();

$router->ajouter('GET', '/catalogue', function (): string {
    return 'Ici, le catalogue';
});

$router->ajouter('GET', '/catalogue/{id}', function (int $id): string {
    return 'Ici, la fiche du document numéro ' . $id;
});

echo $router->repartir($_SERVER['REQUEST_METHOD'],$_SERVER['REQUEST_URI']);