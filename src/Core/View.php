<?php
declare(strict_types=1);

namespace Mediatheque\Core;

class View
{
    // Fabriquer une page complète : le gabarit demandé, placé dans la mise en page commune
    public static function render(string $gabarit, array $donnees = []): string
    {
        // 1. On fabrique le contenu de la page
        $contenu = self::capturer($gabarit, $donnees);

        // 2. On le place dans layout.php, qui reçoit en plus la variable $contenu
        $donnees['contenu'] = $contenu;

        return self::capturer('layout', $donnees);
    }

    // Exécuter un gabarit et récupérer ce qu'il affiche, au lieu de l'envoyer au navigateur
    private static function capturer(string $gabarit, array $donnees): string
    {
        // ['titre' => 'Catalogue'] devient la variable $titre
        extract($donnees);

        ob_start();
        require __DIR__ . '/../../templates/' . $gabarit . '.php';

        return ob_get_clean();
    }
}