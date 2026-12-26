<?php
declare(strict_types=1);
 
namespace Mediatheque\Repository;
 
use Mediatheque\Model\Membre;
 
interface MembreRepository
{
    // Le membre qui porte ce numéro, avec ses emprunts en cours, ou null
    public function trouver(int $id): ?Membre;
 
    // Inscrire un nouveau membre : il reçoit son numéro
    public function enregistrer(Membre $membre): void;
}
