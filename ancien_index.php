<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Mediatheque\Exception\LimiteEmpruntsException;
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Exception\MediathequeException;
use Mediatheque\Model\{Document, Dvd, Livre, LivreNumerique, Magazine, Membre};


$membre = new Membre('Awa', 'awa@gmail.com');

// Création des documents
$livre = new Livre('Dune', 'Frank Herbert', 'ISBN-001');
$dvd = new Dvd('Le Voyage de Chihiro', 'Hayao Miyazaki', 125);
$magazine = new Magazine('Revue Horizons', 12);
$livreNumerique = new LivreNumerique('Les Misérables version numérique', 'Victor Hugo', 'ISBN-006');

// Affichage des documents
echo $livre . PHP_EOL;
echo $dvd . PHP_EOL;
echo $magazine . PHP_EOL;

// Durée des prêts
echo Livre::PREFIXE . PHP_EOL;
echo Dvd::PREFIXE . PHP_EOL;
echo Magazine::PREFIXE . PHP_EOL;

// Emprunts de Awa
try {
    $membre->ajouterEmprunt($livre);
    echo 'Awa a emprunté Dune' . PHP_EOL;

    $membre->ajouterEmprunt($dvd);
    echo 'Awa a emprunté le DVD' . PHP_EOL;

    $membre->ajouterEmprunt($magazine);
    echo 'Awa a emprunté le magazine' . PHP_EOL;

} catch (LimiteEmpruntsException $e) { echo "Refusé : " . $e->getMessage() . "\n"; }

// Quatrième emprunt refusé
try {
   
    $membre->ajouterEmprunt($livreNumerique);
    echo 'Awa a emprunté un 4e document' . PHP_EOL;

} catch (LimiteEmpruntsException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}

// Email invalide
try {
    $membreInvalide = new Membre('Awa', 'pas-un-email');
} catch (DonneesInvalidesException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}

// Document abstrait
try {
    $document = new Document('Mon document');
} catch (Error $e) {
    echo 'Refusé : impossible de créer directement un Document.' . PHP_EOL;
}

//Tableau contenant les trois doucments
$documents = [
    $livre,
    $dvd,
    $magazine,
    $livreNumerique
];

//  Bouche polymorphe 
foreach($documents as $document) {
    echo $document->type() . PHP_EOL;
    echo $document->dureePret() . ' jours ';
    echo $document . PHP_EOL;
}

$membre = new Membre('Jean', 'jean@test.fr');

echo $membre->getCreeLe()->format('d/m/Y H:i:s');

// Test de la fabrique depuisTableau()

$donneesLivre = [
    'type' => 'livre',
    'titre' => 'Les Misérables',
    'auteur' => 'Victor Hugo',
    'isbn' => 'ISBN-010'
];

$documentFabrique = Document::depuisTableau($donneesLivre);

echo PHP_EOL . 'Document créé depuis un tableau :' . PHP_EOL;
echo $documentFabrique . PHP_EOL;
echo $documentFabrique->type() . PHP_EOL;

//Etape 4 : les réferences (RG-11)
echo PHP_EOL . 'Les références :' . PHP_EOL;
foreach ($documents as $document) {
    echo $document->getReference() . ' ' . $document->getTitre() . PHP_EOL;
}
echo $documentFabrique->getReference() . ' ' . $documentFabrique->getTitre() . PHP_EOL;

// Les cas à vérifier de l'incrément 3
echo PHP_EOL . 'Les cas à vérifier :' . PHP_EOL;

// Les cas à vérifier de l'incrément 3
try {
    Document::depuisTableau(['type' => 'jeu']);
} catch (DonneesInvalidesException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}

try {
    Document::depuisTableau([]);
} catch (DonneesInvalidesException $e) {
    echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
}

$nana = new Livre('Nana', 'Emile Zola', 'ISBN-003');
echo 'Document neuf, disponible ? ' . ($nana->estDisponible() ? 'oui' : 'non') . PHP_EOL;

$nana->emprunter();

echo 'Après emprunt, disponible ? ' . ($nana->estDisponible() ? 'oui' : 'non') . PHP_EOL;
echo 'Référence de Nana : ' . $nana->getReference() . PHP_EOL;