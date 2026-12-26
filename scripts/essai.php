<?php
declare(strict_types=1);
 
require __DIR__ . '/../vendor/autoload.php';
 
use Mediatheque\Repository\DocumentsEnMemoire;
 
$depot = new DocumentsEnMemoire();
 
echo count($depot->tous()), ' documents', PHP_EOL;
echo $depot->trouver(3), PHP_EOL;
echo $depot->trouver(5)->createur(), PHP_EOL;
echo $depot->trouver(7)->createur(), PHP_EOL;
var_dump($depot->trouver(9999));
