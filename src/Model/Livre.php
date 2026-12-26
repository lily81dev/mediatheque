<?php

declare(strict_types=1);

namespace Mediatheque\Model;

class Livre extends Document
{


    public function __construct(
        string $titre,
        private string $auteur,
        private string $isbn,
    ) {

        parent::__construct($titre);
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    // retourner le type document
    public function type(): string
    {
        return 'Livre';
    }

    //durée du prêt
    public const DUREE_PRET = 21;
    public const PREFIXE = 'LIV';

    // Affichage du livre
    public function __toString(): string
    {
        return $this->getTitre() . ' - ' . $this->getAuteur() . ' [' . $this->statut->libelle() . ']';
    }

    public function createur(): string
    {

        return $this->auteur;
    }
}
