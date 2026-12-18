<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Exception\MediathequeException;
use Mediatheque\Model\{Dvd, Livre, LivreNumerique, Magazine, Membre};
use Mediatheque\Service\Bibliotheque;

// Affiche « NomCourtDeLException: message »
function afficherRefus(MediathequeException $e): void
{
    echo (new ReflectionClass($e))->getShortName(), ' : ', $e->getMessage(), PHP_EOL;
}

// Affiche « Ava : 2 emprunt(s) »
function afficherMembre(Membre $membre): void
{
    echo $membre->getNom(), ' : ', $membre->nombreEmprunts(), ' emprunt(s)', PHP_EOL;
}
$bibliotheque = new Bibliotheque();

$awa = new Membre('Awa', 'awa@gmail.com');
$bilal = new Membre('Bilal', 'bilal@etf.fr');

$dune = new Livre('Dune', 'Frank Herbert', 'ISBN-001');
$germinal = new Livre('Germinal', 'Emile Zola', 'ISBN-002');
$choristes = new Dvd('Les Choristes', 'Christophe Barratier', 97);
$horizons = new Magazine('Revue Horizons', 12);
$miserables = new LivreNumerique('Les Misérables version numérique', 'Victor Hugo', 'ISBN-006');

$le3mars = new DateTimeImmutable('2026-03-03 10:00');

echo "--- RC-01 : un emprunt réussi ---", PHP_EOL;
$empruntDune = $bibliotheque->emprunter($awa, $dune, $le3mars);
echo $empruntDune->getDateRetourPrevue()->format('d/m/Y'), PHP_EOL;
echo $dune, PHP_EOL;

echo PHP_EOL, "--- Un retour en retard ---", PHP_EOL;
$le29mars = new DateTimeImmutable('2026-03-29 15:00');
echo $empruntDune->joursDeRetard($le29mars), ' jours de retard', PHP_EOL;
echo count($bibliotheque->empruntsEnRetard($le29mars)), ' en retard', PHP_EOL;
$bibliotheque->rendre($empruntDune, $le29mars);
echo count($bibliotheque->empruntsEnRetard($le29mars)), ' en retard après le retour', PHP_EOL;
echo $dune, PHP_EOL;

echo PHP_EOL, "--- RC-02 : un document déjà emprunté ---", PHP_EOL;
$empruntChoristes = $bibliotheque->emprunter($awa, $choristes, $le3mars);

try {
    $bibliotheque->emprunter($bilal, $choristes, $le3mars);
} catch (MediathequeException $e) {
    afficherRefus($e);
}

afficherMembre($bilal);

echo PHP_EOL, "--- RC-03 : le quatrième emprunt d'un membre ---", PHP_EOL;
$bibliotheque->emprunter($awa, $germinal, $le3mars);
$bibliotheque->emprunter($awa, $horizons, $le3mars);
afficherMembre($awa);
try {
    $bibliotheque->emprunter($awa, $dune, $le3mars);
} catch (MediathequeException $e) {
    afficherRefus($e);
}
echo $dune, PHP_EOL;

echo PHP_EOL, "--- Un double retour ---", PHP_EOL;
$le10mars = new DateTimeImmutable('2026-03-10 09:00');
$bibliotheque->rendre($empruntChoristes, $le10mars);
try {
    $bibliotheque->rendre($empruntChoristes, new DateTimeImmutable('2026-03-12 09:00'));
} catch (MediathequeException $e) {
    afficherRefus($e);
}

echo PHP_EOL, "--- RG-03 : un livre numérique, deux membres ---", PHP_EOL;
$bibliotheque->emprunter($awa, $miserables, $le3mars);
$bibliotheque->emprunter($bilal, $miserables, $le3mars);
echo $miserables, PHP_EOL;
afficherMembre($awa);
afficherMembre($bilal);