<?php
declare(strict_types=1);
 
// La seule porte d'entrée du site : toutes les demandes du navigateur arrivent ici.
require __DIR__ . '/../vendor/autoload.php';
 
use Mediatheque\Controller\CatalogueController;
use Mediatheque\Core\Database;
use Mediatheque\Core\Router;
use Mediatheque\Repository\PdoDocumentRepository;
use Mediatheque\Repository\DocumentsEnMemoire;

try {
   $catalogueMemoire = new CatalogueController(new DocumentsEnMemoire());

$catalogue = new CatalogueController(
    new PdoDocumentRepository(Database::connexion()));
 
    $routeur = new Router();
 
    // L'accueil renvoie vers le catalogue
    $routeur->ajouter('GET', '/', function (): string {
        header('Location: /catalogue');
 
        return '';
    });
    $routeur->ajouter('GET', '/catalogue', [$catalogue, 'liste']);
    $routeur->ajouter('GET', '/catalogue/{id}', [$catalogue, 'fiche']);
 
    echo $routeur->repartir($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $erreur) {
    // ENF-07 : en cas de panne, l'utilisateur ne voit jamais le détail technique.
    http_response_code(500);
    echo 'Un problème est survenu. Réessaie plus tard.';
}
