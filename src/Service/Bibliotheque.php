<?php
declare(strict_types=1);

namespace Mediatheque\Service;

use DateTimeImmutable;
use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\LimiteEmpruntsException;
use Mediatheque\Model\Document;
use Mediatheque\Model\Emprunt;
use Mediatheque\Model\Membre;

/**
 * Un membre ne sait pas emprunter tout seul : c'est la médiathèque
 * qui coordonne le membre et le document.
 */
class Bibliotheque
{
    /** @var array<int, Emprunt> Tous les emprunts, en cours ou rendus */
    private array $emprunts = [];

    public function emprunter(Membre $membre, Document $document, DateTimeImmutable $le): Emprunt
    {
        // 1. On CONTRÔLE tout, dans l'ordre du CDC : le membre d'abord...
        if (!$membre->peutEmprunter()) {
            throw new LimiteEmpruntsException();
        }

        // ...puis le document.
        if (!$document->estDisponible()) {
            throw new DocumentIndisponibleException();
        }

        // 2. On n'ÉCRIT qu'à la fin, quand plus rien ne peut échouer.
        $emprunt = new Emprunt($document, $membre, $le);
        $document->emprunter();
        $membre->ajouterEmprunt($document);
        $this->emprunts[] = $emprunt;

        return $emprunt;
    }

    public function rendre(Emprunt $emprunt, DateTimeImmutable $le): void
    {
        // clôturer() lance EmpruntDejaRenduException en cas de double retour.
        // Elle est appelée en premier : si elle refuse, rien d'autre n'est modifié.
        $emprunt->cloturer($le);
        $emprunt->getDocument()->rendre();
        $emprunt->getMembre()->retirerEmprunt($emprunt->getDocument());
    }

    /** @return array<int, Emprunt> */
    public function empruntsEnRetard(DateTimeImmutable $au): array
    {
        $enRetard = [];
        foreach ($this->emprunts as $emprunt) {
            if ($emprunt->estEnCours() && $emprunt->estEnRetard($au)) {
                $enRetard[] = $emprunt;
            }
        }
        return $enRetard;
    }
}