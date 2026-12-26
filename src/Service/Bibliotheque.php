<?php

declare(strict_types=1);

namespace Mediatheque\Service;

use DateTimeImmutable;
use Mediatheque\Exception\LimiteEmpruntsException;
use Mediatheque\Model\Document;
use Mediatheque\Model\Emprunt;
use Mediatheque\Model\Membre;
use Mediatheque\Repository\EmpruntRepository;

/**
 * Un membre ne sait pas emprunter tout seul : c'est la médiathèque
 * qui coordonne le membre et le document.
 */
class Bibliotheque
{
    // Le dépôt des emprunts : c'est lui qui écrit dans la base
    public function __construct(private EmpruntRepository $emprunts) {}

    public function emprunter(Membre $membre, Document $document, DateTimeImmutable $le): Emprunt
    {
        // 1. On contrôle le membre (RG-02)
        if (!$membre->peutEmprunter()) {
            throw new LimiteEmpruntsException();
        }

        // 2. On enregistre. C'est la base qui juge si le document est disponible (RG-03) :
        //    si ce n'est pas le cas, le dépôt lance DocumentIndisponibleException.
        $emprunt = new Emprunt($document, $membre, $le);
        $this->emprunts->enregistrer($emprunt);

        // 3. La base a accepté : on met à jour les objets
        $document->emprunter();
        $membre->ajouterEmprunt($document);

        return $emprunt;
    }
}
