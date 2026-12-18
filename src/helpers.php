<?php
declare(strict_types=1);

// Rendre un texte inoffensif avant de l'afficher dans une page.
// Règle des vues : tout texte qui vient de l'extérieur passe par e().

function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}