<?php 

declare(strict_types=1); 

require __DIR__ . '/vendor/autoload.php'; 


use Mediatheque\Exception\MediathequeException; 
use Mediatheque\Model\{Document, Dvd}; 

  

// 1. Un DVD refusé consomme-t-il un numéro ? 

try { 

    new Dvd('Trop long', 'Quelqu\'un', 0); 

} catch (MediathequeException $e) { 

    echo 'Refusé : ', $e->getMessage(), PHP_EOL; 
} 

echo 'Premier DVD valide : ', (new Dvd('Chihiro', 'Miyazaki', 125))->getReference(), PHP_EOL; 


// 2. Un tableau incomplet donne-t-il une exception métier ? 

try { 

    Document::depuisTableau(['type' => 'livre', 'auteur' => 'Zola', 'isbn' => '1']); 

} catch (MediathequeException $e) { 

    echo 'Exception métier : ', $e->getMessage(), PHP_EOL; 
} 