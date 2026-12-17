<?php
declare(strict_types=1);

namespace Mediatheque\Exception;

use RuntimeException;

/**
 * La mère de toutes les erreurs MÉTIER de la médiathèque.
 * Un seul catch (MediathequeException $e) les attrape toutes.
 */
class MediathequeException extends RuntimeException
{
}