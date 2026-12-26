<?php

declare(strict_types=1);

namespace Mediatheque\Model;

use Mediatheque\Exception\DonneesInvalidesException;


class Membre
{
    use Horodate;

    // Le numéro donné par la base (null tant que le membre n'y est pas)
    private ?int $id = null;

    //declaration du tableau des emprunts
    private array $emprunts = [];

    //Emprunt max par un membre
    public const MAX_EMPRUNTS = 3;

    public function __construct(
        private string $nom,
        private string $email,
    ) {

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new DonneesInvalidesException('Email invalide : ' . $email);
        }
        $this->horodater();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

  // Récupérer l'adresse email
    public function getEmail(): string
    {
        return $this->email;
    }

    public function definirId(int $id): void
    {
        $this->id = $id;
    }

    // Peut-il encore emprunter ? (RG-02)
    public function peutEmprunter(): bool
    {
        return $this->nombreEmprunts() < self::MAX_EMPRUNTS;
    }

    // Ajouter un emprunt
    // Depuis l'incrément 4, le membre ne décide plus rien : il range ou il retire.
    // C'est le service Bibliotheque qui contrôle les règles AVANT de modifier.
    public function ajouterEmprunt(Empruntable $e): void
    {
        $this->emprunts[] = $e;
    }

    // Retirer un emprunt
    public function retirerEmprunt(Empruntable $e): void
    {

        // On recherche le document dans le tableau
        $index = array_search($e, $this->emprunts, true);

        // S'il n'y est pas, il n'y a rien à retirer
        if ($index === false) {
            return;
        }

        // On supprime du tableau emprunt
        unset($this->emprunts[$index]);

        // On remet les index dans l'ordre
        $this->emprunts = array_values($this->emprunts);
    }


    //Récupérer les emprunts
    public function getEmprunts(): array
    {
        return $this->emprunts;
    }
    //compter les emprunts
    public function nombreEmprunts(): int
    {
        return count($this->emprunts);
    }
    //Récupérer le nom
    public function getNom(): string
    {
        return $this->nom;
    }
}
