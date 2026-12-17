<?php
declare(strict_types=1);

namespace Mediatheque\Model;

use DateInterval;
use DateTimeImmutable;
use Mediatheque\Exception\EmpruntDejaRenduException;

class Emprunt
{
    private DateTimeImmutable $dateRetourPrevue;
    private ?DateTimeImmutable $dateRetour = null;

    public function __construct(
        private Document $document,
        private Membre $membre,
        private DateTimeImmutable $dateEmprunt,
    ) {
        // RG-04 : date de retour prévue = date d'emprunt + durée de prêt du type.
        // 'P21D' veut dire « une période de 21 jours (Days) ».
        $this->dateRetourPrevue = $dateEmprunt->add(
            new DateInterval('P' . $document->dureePret() . 'D')
        );
    }

    public function getDocument(): Document
    {
        return $this->document;
    }

    public function getMembre(): Membre
    {
        return $this->membre;
    }


public function getDateEmprunt(): DateTimeImmutable
{
    return $this->dateEmprunt;
}

public function getDateRetourPrevue(): DateTimeImmutable
{
    return $this->dateRetourPrevue;
}

public function getDateRetour(): ?DateTimeImmutable
{
    return $this->dateRetour;
}

public function estEnCours(): bool
{
    return $this->dateRetour === null;
}

public function cloturer(DateTimeImmutable $le): void
{
    if ($this->dateRetour !== null) {
        throw new EmpruntDejaRenduException($this->dateRetour);
    }
    $this->dateRetour = $le;
}

/**
 * RG-05 : on compare des JOURS, jamais des heures.
 * setTime(0, 0) ramène chaque date à minuit avant la comparaison.
 */
public function estEnRetard(DateTimeImmutable $au): bool
{
    return $au->setTime(0, 0) > $this->dateRetourPrevue->setTime(0, 0);
}

public function joursDeRetard(DateTimeImmutable $au): int
{
    if (!$this->estEnRetard($au)) {
        return 0;
    }

    return (int) $this->dateRetourPrevue->setTime(0, 0)->diff($au->setTime(0, 0))->days;
    }
}
