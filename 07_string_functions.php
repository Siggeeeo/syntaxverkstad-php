<?php
echo "<h2>explode</h2>";

$mening = "Volvo,Saab,Toyota,BMW";
$bilar = explode(",", $mening);

echo "<pre>";
print_r($bilar);
echo "</pre>";
echo "Andra bilen: " . $bilar[1] . "<br>";


$text = "Jag går tredje året på gymnasiet";
$ord = explode(" ", $text);
echo "Antal ord: " . count($ord) . "<br>";



echo "<h2>implode</h2>";

$frukter = ["äpple", "banan", "päron"];
echo implode(", ", $frukter) . "<br>";    
echo implode(" - ", $frukter) . "<br>";   

echo implode(" och ", $bilar) . "<br>";


echo "<h2>str_replace</h2>";

$halsning = "Hej Pelle, välkommen Pelle!";
echo str_replace("Pelle", "Sigge", $halsning) . "<br>";  
$fult = "Det här är dåligt och tråkigt";
echo str_replace(["dåligt", "tråkigt"], ["bra", "kul"], $fult) . "<br>";



echo "<h2>Alla tre</h2>";

$datum = "2026-12-02";
$delar = explode("-", $datum);        
$svenskt = implode("/", array_reverse($delar));  
echo "Original: " . $datum . "<br>";
echo "Omvänt: " . $svenskt . "<br>";
echo "Med punkter: " . str_replace("-", ".", $datum) . "<br>";
?>