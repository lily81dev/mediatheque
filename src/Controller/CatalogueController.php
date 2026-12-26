<?php
declare(strict_types=1);
 
namespace Mediatheque\Controller;
 
use Mediatheque\Core\Router;
use Mediatheque\Core\View;
use Mediatheque\Repository\DocumentRepository;
 
// Le contrôleur reçoit la demande, interroge le dépôt, choisit la vue.
// Ni HTML ni règle métier ici.
class CatalogueController
{
    public const PAR_PAGE = 20;
 
    public function __construct(private DocumentRepository $documents)
    {
    }
 
    // La liste des documents, 20 par page
    public function liste(): string
    {
        $tous = $this->documents->tous();
        $pages = max(1, (int) ceil(count($tous) / self::PAR_PAGE));
 
        // ?page= vient de l'adresse : on le force en entier, puis on le borne entre 1 et $pages
        $page = (int) ($_GET['page'] ?? 1);
        $page = max(1, min($page, $pages));
 
        // On découpe : la page 2 commence au 21e document. « true » garde les numéros.
        $documents = array_slice($tous, ($page - 1) * self::PAR_PAGE, self::PAR_PAGE, true);
 
        return View::render('catalogue/liste', [
            'titre' => 'Catalogue',
            'documents' => $documents,
            'page' => $page,
            'pages' => $pages,
            'total' => count($tous),
        ]);
    }
 
    // La fiche d'un document
    public function fiche(int $id): string
    {
        $document = $this->documents->trouver($id);
        if ($document === null) {
            return Router::introuvable();
        }
 
        return View::render('catalogue/fiche', [
            'titre' => $document->getTitre(),
            'document' => $document,
        ]);
    }
}