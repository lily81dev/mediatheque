<?php
declare(strict_types=1);
 
require __DIR__ . '/../vendor/autoload.php';
 
use Mediatheque\Core\Database;
use Mediatheque\Exception\MediathequeException;
use Mediatheque\Model\Membre;
use Mediatheque\Repository\PdoDocumentRepository;
use Mediatheque\Repository\PdoEmpruntRepository;
use Mediatheque\Repository\PdoMembreRepository;
use Mediatheque\Service\Bibliotheque;
 
$pdo = Database::connexion();
$documents = new PdoDocumentRepository($pdo);
$membres = new PdoMembreRepository($pdo);
$bibliotheque = new Bibliotheque(new PdoEmpruntRepository($pdo));
 
$aujourdhui = new DateTimeImmutable('2026-12-15');
 
// Affiche le statut d'un document, relu dans la base
function afficherStatut(PdoDocumentRepository $documents, int $id): void
{
    echo '  En base : ', $documents->trouver($id), PHP_EOL;
}
 
echo "--- 1. Un emprunt réussi ---", PHP_EOL;
$david = $membres->trouver(4);
$nana = $documents->trouver(4);
$emprunt = $bibliotheque->emprunter($david, $nana, $aujourdhui);
echo '  À rendre le ', $emprunt->getDateRetourPrevue()->format('d/m/Y'), PHP_EOL;
afficherStatut($documents, 4);
 
echo PHP_EOL, "--- 2. Le même document, une deuxième fois ---", PHP_EOL;
try {
    $bibliotheque->emprunter($membres->trouver(5), $documents->trouver(4), $aujourdhui);
} catch (MediathequeException $e) {
    echo '  Refusé : ', $e->getMessage(), PHP_EOL;
}
 
echo PHP_EOL, "--- 3. La limite, qui tient d'un script à l'autre ---", PHP_EOL;
$bibliotheque->emprunter($david, $documents->trouver(9), $aujourdhui);
$bibliotheque->emprunter($david, $documents->trouver(10), $aujourdhui);
$david = $membres->trouver(4);
echo '  ', $david->getNom(), ' : ', $david->nombreEmprunts(), ' emprunt(s) relus dans la base', PHP_EOL;
try {
    $bibliotheque->emprunter($david, $documents->trouver(11), $aujourdhui);
} catch (MediathequeException $e) {
    echo '  Refusé : ', $e->getMessage(), PHP_EOL;
}
afficherStatut($documents, 11);
 
echo PHP_EOL, "--- 4. Une panne au milieu : tout est annulé ---", PHP_EOL;
$fantome = new Membre('Fantôme', 'fantome@example.com');
$fantome->definirId(9999);
try {
    $bibliotheque->emprunter($fantome, $documents->trouver(12), $aujourdhui);
} catch (PDOException $e) {
    echo '  La base a refusé la ligne d\'emprunt : ce membre n\'existe pas.', PHP_EOL;
}
afficherStatut($documents, 12);
 
echo PHP_EOL, "--- 5. Deux membres, le même email (RG-19) ---", PHP_EOL;
try {
    $membres->enregistrer(new Membre('Awa Bis', 'awa@example.com'));
} catch (MediathequeException $e) {
    echo '  Refusé : ', $e->getMessage(), PHP_EOL;
}
 
echo PHP_EOL, "--- 6. Un nom qui ressemble à une attaque ---", PHP_EOL;
$pirate = new Membre("Robert'; DROP TABLE membres; --", 'robert@example.com');
$membres->enregistrer($pirate);
echo '  Enregistré sous le numéro ', $pirate->getId(), ' : ', $membres->trouver($pirate->getId())->getNom(), PHP_EOL;
echo '  La table existe toujours : ', $pdo->query('SELECT COUNT(*) FROM membres')->fetchColumn(), ' membres', PHP_EOL;
