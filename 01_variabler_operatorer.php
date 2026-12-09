<?php

$bil = ["marke" => "Volvo", "ar" => 2015, "ny" => false];

echo "<h2>echo</h2>";
echo $bil["marke"] . "<br>";  

echo "<h2>print_r</h2>";
echo "<pre>";
print_r($bil);                 
echo "</pre>";

echo "<h2>var_dump</h2>";
echo "<pre>";
var_dump($bil);                
echo "</pre>";
?>


<h2>Tabell</h2>
<table border="1">
    <tr><th>Egenskap</th><th>Värde</th></tr>
    <?php foreach ($bil as $key => $value): ?>
        <tr><td><?= $key ?></td><td><?= var_export($value, true) ?></td></tr>
    <?php endforeach; ?>
</table>