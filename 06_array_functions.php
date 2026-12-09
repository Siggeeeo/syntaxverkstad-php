<?php

echo "<h2>5.1 array_filter</h2>";

$alder = [12, 17, 18, 22, 15, 30];

$vuxna = array_filter($alder, fn($a) => $a >= 18);
print_r($vuxna);

echo "<h2>5.1 array_map</h2>";

$namn = ["sigge", "anna", "omar"];

$storaNamn = array_map(fn($n) => ucfirst($n), $namn);
print_r($storaNamn);

$priser = [49, 120, 15];
$prisText = array_map(fn($p) => $p . " kr", $priser);
print_r($prisText);


echo "<h2>5.2 Större än 5, gånger 2</h2>";

$tal = [3, 8, 1, 12, 5, 7, 2, 10, 6, 4];

$storre = array_filter($tal, fn($t) => $t > 5);
echo "Större än 5: ";
print_r($storre);
echo "<br>";

$dubblade = array_map(fn($t) => $t * 2, $storre);
echo "Gånger 2: ";
print_r($dubblade);
echo "<br>";

$snabb = array_map(fn($t) => $t * 2, array_filter($tal, fn($t) => $t > 5));
echo "På en rad: ";
print_r($snabb);


echo "<h2>Samma sak med foreach</h2>";

$resultat = [];
foreach ($tal as $t) {
    if ($t > 5) {
        $resultat[] = $t * 2;
    }
}
print_r($resultat);
?>