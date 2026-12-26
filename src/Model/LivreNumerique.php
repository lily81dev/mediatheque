<?php
declare(strict_types=1);

namespace Mediatheque\Model;

class LivreNumerique extends Livre {
    // Emprunter : aucune modification de disponibilité
    public function emprunter(): void {
        // Ne rien faire
    }
    //Rendre : aucun modification de disponibilité
    public function rendre () : void {
        // Ne rien faire
    }


// Toujours disponible
public function estDisponible() : bool {
    return true;
    }

    public function type(): string{
        return 'Livre numérique';
    }


// fichier se prête à plusieurs personnes en même temps 
public function estPhysique(): bool {
    return false;
    }
}