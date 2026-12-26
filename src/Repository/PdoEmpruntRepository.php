<?php
declare(strict_types=1);
 
namespace Mediatheque\Repository;
 
use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Model\Emprunt;
use PDO;
use Throwable;
 
class PdoEmpruntRepository implements EmpruntRepository
{
    public function __construct(private PDO $pdo)
    {
    }
 
    // Un emprunt, c'est deux écritures : le statut du document, et la ligne d'emprunt.
    // La transaction garantit que les deux sont enregistrées, ou aucune.
    public function enregistrer(Emprunt $emprunt): void
    {
        $document = $emprunt->getDocument();
 
        $this->pdo->beginTransaction();
        try {
            if ($document->estPhysique()) {
                // Le test « est-il disponible ? » et la modification sont UNE seule instruction
                $requete = $this->pdo->prepare(
                    "UPDATE documents SET statut = 'emprunte' WHERE id = :id AND statut = 'disponible'"
                );
                $requete->execute(['id' => $document->getId()]);
 
                // Aucune ligne modifiée : le document n'était pas disponible
                if ($requete->rowCount() === 0) {
                    throw new DocumentIndisponibleException();
                }
            }
 
            $requete = $this->pdo->prepare(
                'INSERT INTO emprunts (document_id, membre_id, emprunte_le, retour_prevu_le)
                 VALUES (:document, :membre, :emprunte, :prevu)'
            );
            $requete->execute([
                'document' => $document->getId(),
                'membre' => $emprunt->getMembre()->getId(),
                'emprunte' => $emprunt->getDateEmprunt()->format('Y-m-d'),
                'prevu' => $emprunt->getDateRetourPrevue()->format('Y-m-d'),
            ]);
 
            // Tout s'est bien passé : on valide les deux écritures
            $this->pdo->commit();
        } catch (Throwable $erreur) {
            // Un problème : on annule tout ce qui a été fait depuis beginTransaction()
            $this->pdo->rollBack();
            throw $erreur;
        }
    }
}