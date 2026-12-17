<?php
declare(strict_types=1);

namespace Mediatheque\Exception;

use DateTimeImmutable;

/** On ne peut pas rendre deux fois le même emprunt. */
class EmpruntDejaRenduException extends MediathequeException
{
    public function __construct(DateTimeImmutable $dateRetour)
    {
        parent::__construct(
            'Ce document a déjà été rendu le ' . $dateRetour->format('d/m/Y') . '.'
        );
    }
}