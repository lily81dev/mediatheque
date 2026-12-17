<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Mediatheque\Exception\MediathequeException;
use Mediatheque\Model\{Dvd, Emprunt, Livre, Magazine, Membre};
use Mediatheque\Exception\EmpruntDejaRenduException;

$awa = new Membre('Awa', 'awa@example.com');
$le13mars = new DateTimeImmutable('2026-03-03 10:00');

// --- 1. La date de retour prévue (RG-04) ---

$empruntLivre = new Emprunt(
    new Livre('Dune', 'Frank Herbert', 'ISBN-001'),
    $awa,
    $le13mars
);

$empruntDvd = new Emprunt(
    new Dvd('Les Choristes', 'Christophe Barratier', 97),
    $awa,
    $le13mars
);

$empruntMagazine = new Emprunt(
    new Magazine('Revue Horizons', 12),
    $awa,
    $le13mars
);

echo "--- 1. La date de retour prévue (RG-04) ---", PHP_EOL;

echo 'Livre    : ',
    $empruntLivre->getDateRetourPrevue()->format('d/m/Y'),
    PHP_EOL;

echo 'DVD      : ',
    $empruntDvd->getDateRetourPrevue()->format('d/m/Y'),
    PHP_EOL;

echo 'Magazine : ',
    $empruntMagazine->getDateRetourPrevue()->format('d/m/Y'),
    PHP_EOL;


// --- 2. En retard ou pas ? (RG-05) ---

$leJourMeme = new DateTimeImmutable('2026-03-24 23:30');
$leLendemain = new DateTimeImmutable('2026-03-25 08:00');
$cinqJoursApres = new DateTimeImmutable('2026-03-29 15:00');

echo PHP_EOL, "--- 2. En retard ou pas ? (RG-05) ---", PHP_EOL;

echo 'Le 24/03 à 23 h 30 : ',
    $empruntLivre->estEnRetard($leJourMeme)
        ? 'en retard'
        : "à l'heure",
    PHP_EOL;

echo 'Le 25/03 à 08 h 00 : ',
    $empruntLivre->estEnRetard($leLendemain)
        ? 'en retard'
        : "à l'heure",
    PHP_EOL;

echo 'Le 24/03 : ',
    $empruntLivre->joursDeRetard($leJourMeme),
    ' jour(s) de retard',
    PHP_EOL;

echo 'Le 29/03 : ',
    $empruntLivre->joursDeRetard($cinqJoursApres),
    ' jour(s) de retard',
    PHP_EOL;


// --- 3. Clôturer un emprunt ---

echo PHP_EOL, "--- 3. Clôturer un emprunt ---", PHP_EOL;

$empruntLivre->cloturer($leLendemain);

echo 'Emprunt en cours : ',
    $empruntLivre->estEnCours() ? 'Oui' : 'Non',
    PHP_EOL;

echo 'Date de retour : ',
    $empruntLivre->getDateRetour()->format('d/m/Y H:i'),
    PHP_EOL;


// --- 4. Tester une double clôture ---

echo PHP_EOL, "--- 4. Tester une double clôture ---", PHP_EOL;

try {
    $empruntLivre->cloturer($cinqJoursApres);
} catch (EmpruntDejaRenduException $e) {
    echo 'Erreur : ', $e->getMessage(), PHP_EOL;
}

echo 'Le 29/03 : ', $empruntLivre->joursDeRetard($cinqJoursApres), ' jour(s) de retard', PHP_EOL;

echo PHP_EOL, "--- 3. Clôturer, puis clôturer une deuxième fois ---", PHP_EOL;

echo 'Avant : ', $empruntDvd->estEnCours() ? 'en cours' : 'rendu', PHP_EOL;

$empruntDvd->cloturer(new DateTimeImmutable('2026-03-10'));

echo 'Après : ', $empruntDvd->estEnCours() ? 'en cours' : 'rendu', PHP_EOL;

try {
    $empruntDvd->cloturer(new DateTimeImmutable('2026-03-12'));
} catch (MediathequeException $e) {
    echo 'Refusé : ', $e->getMessage(), PHP_EOL;
}