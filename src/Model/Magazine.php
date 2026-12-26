<?php

declare(strict_types=1);

namespace Mediatheque\Model;

class Magazine extends Document
{
    public function __construct(
        string $titre,
        private int $numero
    ) {
        parent::__construct($titre);
    }

    // Récupérer le numéro
    public function getNumero(): int
    {
        return $this->numero;
    }

    // Retourner le type du document
    public function type(): string
    {
        return 'Magazine';
    }

    //Durée du prêt
    public const DUREE_PRET = 3;
    public const PREFIXE = 'MAG';

    //Affichage du magazine
    public function __toString(): string
    {
        return $this->getTitre()
            . ' n° ' . $this->numero
            . ' [' . $this->statut->libelle() . ']';
    }
    public function createur(): string
    {
        return '—';
    }
}
