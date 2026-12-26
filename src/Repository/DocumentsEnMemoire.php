<?php
declare(strict_types=1);
 
namespace Mediatheque\Repository;
 
use Mediatheque\Model\Document;
 
class DocumentsEnMemoire implements DocumentRepository
{
    // Les documents, rangés par numéro : [1 => Dune, 2 => Les Misérables, ...]
    private array $documents = [];
 
    public function __construct()
    {
        $fiches = [
            ['type' => 'livre', 'titre' => 'Dune', 'auteur' => 'Frank Herbert', 'isbn' => 'ISBN-001'],
            ['type' => 'livre', 'titre' => 'Les Misérables', 'auteur' => 'Victor Hugo', 'isbn' => 'ISBN-002'],
            ['type' => 'livre', 'titre' => 'Germinal', 'auteur' => 'Émile Zola', 'isbn' => 'ISBN-003'],
            ['type' => 'livre', 'titre' => 'Nana', 'auteur' => 'Émile Zola', 'isbn' => 'ISBN-004'],
            ['type' => 'dvd', 'titre' => 'Le Voyage de Chihiro', 'realisateur' => 'Hayao Miyazaki', 'duree_minutes' => 125],
            ['type' => 'dvd', 'titre' => 'Les Choristes', 'realisateur' => 'Christophe Barratier', 'duree_minutes' => 97],
            ['type' => 'magazine', 'titre' => 'Revue Horizons', 'numero' => 12],
            ['type' => 'livre_numerique', 'titre' => 'Initiation à PHP', 'auteur' => 'A. Chariete', 'isbn' => 'ISBN-005'],
            ['type' => 'livre', 'titre' => 'Le Petit Prince', 'auteur' => 'Antoine de Saint-Exupéry', 'isbn' => 'ISBN-006'],
            ['type' => 'livre', 'titre' => 'L\'Étranger', 'auteur' => 'Albert Camus', 'isbn' => 'ISBN-007'],
            ['type' => 'livre', 'titre' => 'Madame Bovary', 'auteur' => 'Gustave Flaubert', 'isbn' => 'ISBN-008'],
            ['type' => 'livre', 'titre' => 'Candide', 'auteur' => 'Voltaire', 'isbn' => 'ISBN-009'],
            ['type' => 'livre', 'titre' => 'Le Rouge et le Noir', 'auteur' => 'Stendhal', 'isbn' => 'ISBN-010'],
            ['type' => 'livre', 'titre' => 'Notre-Dame de Paris', 'auteur' => 'Victor Hugo', 'isbn' => 'ISBN-011'],
            ['type' => 'livre', 'titre' => 'Fahrenheit 451', 'auteur' => 'Ray Bradbury', 'isbn' => 'ISBN-012'],
            ['type' => 'livre', 'titre' => 'Le Comte de Monte-Cristo', 'auteur' => 'Alexandre Dumas', 'isbn' => 'ISBN-013'],
            ['type' => 'livre', 'titre' => 'L\'Assommoir', 'auteur' => 'Émile Zola', 'isbn' => 'ISBN-014'],
            ['type' => 'livre', 'titre' => 'Les Fleurs du mal', 'auteur' => 'Charles Baudelaire', 'isbn' => 'ISBN-015'],
            ['type' => 'dvd', 'titre' => 'Amélie Poulain', 'realisateur' => 'Jean-Pierre Jeunet', 'duree_minutes' => 122],
            ['type' => 'dvd', 'titre' => 'Intouchables', 'realisateur' => 'Olivier Nakache', 'duree_minutes' => 112],
            ['type' => 'dvd', 'titre' => 'La Haine', 'realisateur' => 'Mathieu Kassovitz', 'duree_minutes' => 98],
            ['type' => 'dvd', 'titre' => 'Persepolis', 'realisateur' => 'Marjane Satrapi', 'duree_minutes' => 96],
            ['type' => 'magazine', 'titre' => 'Science Express', 'numero' => 45],
            ['type' => 'magazine', 'titre' => 'Cuisine du Monde', 'numero' => 8],
            ['type' => 'livre', 'titre' => 'Guide du <b>HTML</b> & du CSS', 'auteur' => 'A. Auteur', 'isbn' => 'ISBN-016'],
        ];
 
        // Chaque fiche devient un objet, grâce à la fabrique de l'incrément 3.
        // Le premier document reçoit le numéro 1, le deuxième le numéro 2, etc.
        $numero = 1;
        foreach ($fiches as $fiche) {
            $this->documents[$numero] = Document::depuisTableau($fiche);
            $numero++;
        }
 
        // Pour voir les deux statuts dans le catalogue : deux documents sont sortis.
        $this->documents[3]->emprunter();
        $this->documents[5]->emprunter();
    }
 
    public function tous(): array
    {
        return $this->documents;
    }
 
    public function trouver(int $id): ?Document
    {
        return $this->documents[$id] ?? null;
    }
}
