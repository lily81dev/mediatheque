<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Model\Document;
use PDO;

// Le même contrat que DocumentsEnMemoire, mais les documents viennent de la base.
class PdoDocumentRepository implements DocumentRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function tous(): array
    {
        $lignes = $this->pdo->query('SELECT * FROM documents ORDER BY id')->fetchAll();

        // Chaque ligne de la table devient un objet, rangé sous son numéro
        $documents = [];
        foreach ($lignes as $ligne) {
            $documents[(int) $ligne['id']] = Document::depuisTableau($ligne);
        }

        return $documents;
    }


public function trouver(int $id): ?Document
{
    // La requête est préparée : id est un trou, rempli ensuite par execute()
    $requete = $this->pdo->prepare('SELECT * FROM documents WHERE id = :id');
    $requete->execute(['id' => $id]);
    $ligne = $requete->fetch();

    if ($ligne === false) {
        return null;
    }

    return Document::depuisTableau($ligne);
    }
}