<?php
declare(strict_types=1);

namespace Mediatheque\Model;

use Mediatheque\Exception\DonneesInvalidesException;

class Dvd extends Document
{
    public function __construct(
        string $titre,
        private string $realisateur,
        private int $dureeMinutes
    ) {
        // Durée du film entre 1 et 600 minutes
        if ($dureeMinutes < 1 || $dureeMinutes > 600) {
            throw new DonneesInvalidesException(
                'La durée du DVD doit être comprise entre 1 et 600 minutes.'
            );
        }
         // Construire le document après vérification
        parent::__construct($titre);

    }


    // Retourner le type du document
public function type(): string {
    return 'DVD';
}

    // Récupérer le réalisateur
    public function getRealisateur(): string {
        return $this->realisateur;
    }

    // Récupérer la durée
    public function getDureeMinutes(): int {
        return $this->dureeMinutes;
    }

    // Durée du prêt
    public const DUREE_PRET = 7;
    public const PREFIXE = 'DVD';

    // Affichage du DVD
    public function __toString(): string { 
    return $this->getTitre() 
        . ' - ' . $this->realisateur 
        . ', ' . $this->dureeMinutes . ' min' 
        . ' [' . $this->statut->libelle() . ']'; 
    } 
    public function createur(): string {
    return $this->realisateur;
}
}