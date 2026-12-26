<?php
declare(strict_types=1);

namespace Mediatheque\Exception;
/**RG-03 : on ne peut pas emprunter un document déjà emprunté. */
class DocumentIndisponibleException extends MediathequeException 
{
    public function __construct()
    {
        parent::__construct('Déjà emprunté.');
    }
}
