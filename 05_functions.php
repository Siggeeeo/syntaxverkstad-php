<?php

echo "<h2>4.1 return</h2>";

function halsaUtanReturn($namn) {
    echo "hej " . $namn ."<br>";
}

halsaUtanReturn("Sigge");

function dubbla($tal) {
    return $tal *2;
    echo "Detta körs aldrig";

}

$svar = dubbla(4);
echo "dubbla(4) = " . $svar . "<br>";
echo "Kan räknas vidare: dubbla(4) + 10 = " . (dubbla(4) +10) . "<br>";

var_dump(halsaUtanReturn("test"));

echo "<h2>4.2 Medelvärde </h2>";

function medelvarde($a, $b) {
return ($a + $b) / 2;
}

$medelAnonym = function ($a, $b) {
return ($a + $b) / 2;
};

$medelArrow = fn($a, $b) => ($a + $b) / 2;

echo "Namngiven: " . medelvarde(4, 8) . "<br>";
echo "Anonym: " . medelAnonym(4, 8) . "<br>";
echo "Arrow: " . medelArrow(4, 8) . "<br>";

echo "<h2>Scope</h2>";

$x = 10;

function visaX() {
   
    return isset($x) ? $x : "x finns inte inne i funktionen";
}
echo visaX() . "<br>";


function visaXRatt($x) {
    return "x är " . $x;
}
echo visaXRatt($x);
?>