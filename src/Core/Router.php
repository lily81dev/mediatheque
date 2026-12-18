<?php
declare(strict_types=1);

namespace Mediatheque\Core;

class Router
{
    // La liste des routes connues : [méthode, motif, action]
    private array $routes = [];

    // Enregistrer une route. Le motif peut contenir un paramètre : /catalogue/{id}
    public function ajouter(string $methode, string $motif, callable $action): void
    {
        // {id} devient (?P<id>[0-9]+) : « un nombre, que l'on appelle id »
       $regex = '~^' . preg_replace('~\{(\w+)\}~', '(?P<$1>[0-9]+)', $motif) . '$~';
        $this->routes[] = [$methode, $regex, $action];
    }

    // Trouver la route qui correspond à l’adresse demandée, et lancer son action
    public function repartir(string $methode, string $uri): string
    {
        // On garde seulement le chemin : /catalogue?page=2 devient /catalogue
$chemin = parse_url($uri, PHP_URL_PATH);

foreach ($this->routes as [$methodeRoute, $regex, $action]) {
    if ($methodeRoute === $methode && preg_match($regex, $chemin, $trouves) === 1) {
        // On récupère les paramètres nommés, et on les transforme en entiers
        $parametres = [];
        foreach ($trouves as $nom => $valeur) {
            if (is_string($nom)) {
                $parametres[$nom] = (int) $valeur;
            }
        }

        return $action(...$parametres);
    }
}

return self::introuvable();
}

// Aucune route ne correspond : page 404
public static function introuvable(): string
{
    http_response_code(404);

    return View::render('erreur/404' , ['titre' => 'Page introuvable']);
    }
}