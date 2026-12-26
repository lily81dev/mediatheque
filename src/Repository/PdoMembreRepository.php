<?php
declare(strict_types=1);
 
namespace Mediatheque\Repository;
 
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Model\Document;
use Mediatheque\Model\Membre;
use PDO;
use PDOException;
 
class PdoMembreRepository implements MembreRepository
{
    public function __construct(private PDO $pdo)
    {
    }
 public function trouver(int $id): ?Membre
    {
        $requete = $this->pdo->prepare('SELECT * FROM membres WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
 
        if ($ligne === false) {
            return null;
        }
 
        $membre = new Membre($ligne['nom'], $ligne['email']);
        $membre->definirId((int) $ligne['id']);
 
        // On lui rend ses emprunts en cours : sans eux, la limite de 3 ne voudrait plus rien dire
        $requete = $this->pdo->prepare(
            'SELECT d.* FROM emprunts e
             JOIN documents d ON d.id = e.document_id
             WHERE e.membre_id = :id AND e.rendu_le IS NULL'
        );
        $requete->execute(['id' => $id]);
        foreach ($requete->fetchAll() as $ligneDocument) {
            $membre->ajouterEmprunt(Document::depuisTableau($ligneDocument));
        }
 
        return $membre;
    }
 
    public function enregistrer(Membre $membre): void
    {
        // Le numéro de carte : MQV-00006 pour le sixième membre
        $suivant = (int) $this->pdo->query('SELECT COALESCE(MAX(id), 0) + 1 FROM membres')->fetchColumn();
        $carte = sprintf('MQV-%05d', $suivant);
 
        try {
            $requete = $this->pdo->prepare(
                'INSERT INTO membres (numero_carte, nom, email) VALUES (:carte, :nom, :email)'
            );
            $requete->execute([
                'carte' => $carte,
                'nom' => $membre->getNom(),
                'email' => $membre->getEmail(),
            ]);
        } catch (PDOException $erreur) {
            // 23000 : la base refuse, parce qu'une contrainte d'unicité n'est pas respectée (RG-19)
            if ($erreur->getCode() === '23000') {
                throw new DonneesInvalidesException('Cet email est déjà utilisé : ' . $membre->getEmail());
            }
            throw $erreur;
        }
 
        $membre->definirId((int) $this->pdo->lastInsertId());
    }
}
