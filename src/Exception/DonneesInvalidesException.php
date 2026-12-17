<?php
declare(strict_types=1);

namespace Mediatheque\Exception;
/**
 * Une donnée fautive : titre vide, email invalide, durée de DVD hors limites,
 * type de document inconnu. Le message décrit la donnée fautive
 */
class DonneesInvalidesException extends MediathequeException
{
}