<?php
declare(strict_types=1);
 
namespace Mediatheque\Repository;
 
use Mediatheque\Model\Document;

// Le contrat : « je sais donner tous les documents, et en trouver un par son numéro ».
// Le contrôleur ne connaît que ce contrat. Aujourd'hui, un tableau. Demain, une base de données.
interface DocumentRepository
{
    // Tous les documents, rangés par numéro : [1 => ..., 2 => ..., 3 => ...]
    public function tous(): array;
 
    // Le document qui porte ce numéro, ou null s'il n'existe pas
    public function trouver(int $id): ?Document;
}
