<?php
declare(strict_types=1);
 
namespace Mediatheque\Repository;
 
use Mediatheque\Model\Emprunt;
 
interface EmpruntRepository
{
    // Inscrire un emprunt. Lance DocumentIndisponibleException si le document est déjà sorti.
    public function enregistrer(Emprunt $emprunt): void;
}
