<?php
declare(strict_types=1);

namespace Mediatheque\Exception;

use Mediatheque\Model\Membre;

/** RG-02 : un membre ne peut pas dépasser la limite d'emprunts. */
class LimiteEmpruntsException extends MediathequeException
{
    public function __construct()
    {
        // Le nombre vient de la constante : la règle n'est écrite qu'une fois.
        parent::__construct(sprintf('Limite de %d emprunts atteinte.', Membre::MAX_EMPRUNTS));
    }
}