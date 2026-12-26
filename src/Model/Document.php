<?php

declare(strict_types=1);

namespace Mediatheque\Model;

use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;


// Classe abstraite qui ne peut pas être instancier
abstract class Document implements Empruntable
{

    use Horodate;

    private ?int $id = null;
    private string $titre;
    private string $reference;
    protected Statut $statut = Statut::Disponible;

    // Un compteur par préfixe, partagé par tous les documents
    private static array $compteurs = [
        'LIV' => 0,
        'DVD' => 0,
        'MAG' => 0,
    ];

    public function __construct(string $titre)
    {
        if (trim($titre) === '') {
            throw new DonneesInvalidesException('Le titre ne peut pas être vide.');
        }
        $this->titre = $titre;
        $this->reference = self::prochaineReference(static::PREFIXE);
        $this->horodater();
    }
    //Fabriquer la référence suivante pour un  prefixe : LIV-000001
    private static function prochaineReference(string $prefixe): string
    {
        self::$compteurs[$prefixe] = self::$compteurs[$prefixe] + 1;

        return sprintf('%s-%06d', $prefixe, self::$compteurs[$prefixe]);
    }

    // Récupérer le numéro donné par la base (null tant que le document n'y est pas)
    public function getId(): ?int
    {
        return $this->id;
    }

    // Reprendre les valeurs enregistrées en base
    public function restaurer(int $id, string $reference, Statut $statut): void
    {
        $this->id = $id;
        $this->reference = $reference;
        $this->statut = $statut;
    }

    // Un document physique ne se prête qu'à une personne à la fois
    public function estPhysique(): bool
    {
        return true;
    }

    //Emprunter un document
    public function emprunter(): void
    {
        if ($this->statut === Statut::Emprunte) {
            throw new DocumentIndisponibleException();
        }
        $this->statut = Statut::Emprunte;
    }
    // Rendre un document

    public function rendre(): void
    {
        $this->statut = Statut::Disponible;
    }

    //vérifier la disponibilité

    public function estDisponible(): bool
    {
        return $this->statut === Statut::Disponible;
    }

    // Récupérer le titre
    public function getTitre(): string
    {
        return $this->titre;
    }

    // Récupérer la référence
    public function getReference(): string
    {
        return $this->reference;
    }

    // Récupérer le statut
    public function getStatut(): Statut
    {
        return $this->statut;
    }

    //affichage commun
    public function __toString(): string
    {
        return $this->titre . ' [' . $this->statut->libelle() . ']';
    }

    public function dureePret(): int
    {
        return static::DUREE_PRET;
    }

    // Reconstruire un document à partir d'un tableau
    public static function depuisTableau(array $donnees): self
    {
        $document = match ($donnees['type'] ?? '') {
            'livre' => new Livre(
                $donnees['titre'] ?? '',
                $donnees['auteur'] ?? $donnees['createur'] ?? '',
                $donnees['isbn'] ?? ''
            ),

            'livre_numerique' => new LivreNumerique(
                $donnees['titre'] ?? '',
                $donnees['auteur'] ?? $donnees['createur'] ?? '',
                $donnees['isbn'] ?? ''
            ),

            'dvd' => new Dvd(
                $donnees['titre'] ?? '',
                $donnees['realisateur'] ?? $donnees['createur'] ?? '',
                (int) ($donnees['duree_minutes'] ?? 0)
            ),

            'magazine' => new Magazine(
                $donnees['titre'] ?? '',
                (int) ($donnees['numero'] ?? 0)
            ),
            default => throw new DonneesInvalidesException(
                'Type de document inconnu : ' . ($donnees['type'] ?? 'absent')
            ),
        };

        // La fiche vient de la base : on reprend son numéro, sa référence et son statut
        if (isset($donnees['id'])) {
            $document->restaurer(
                (int) ($donnees['id'] ?? 0),
                $donnees['reference'] ?? '',
                Statut::from($donnees['statut'] ?? '')
            );
        }
        return $document;
    }

    //function abstraite à définir dans les classes filles, définir sa dure de prêt 
    abstract public function type(): string;

    // Auteur pour un livre, réalisateur pour un DVD, tiret pour un magazine 
    abstract public function createur(): string;
}
