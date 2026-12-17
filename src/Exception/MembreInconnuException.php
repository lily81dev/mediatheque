<?php
declare(strict_types=1);

namespace Mediatheque\Exception;

/** Adhérent introuvable (servira au jour 8). */
class MembreInconnuException extends MediathequeException
{
    public function __construct()
    {
        parent::__construct('Adhérent introuvable.');
    }
}

