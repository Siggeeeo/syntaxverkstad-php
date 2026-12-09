<?php

echo "<h2>Heltal</h2>";
var_dump(5 == 5);        
var_dump(5 === 5);      
echo "<br>";

echo "<h2>Heltal mot sträng</h2>";
var_dump(5 == "5");     
var_dump(5 === "5");    
echo "<br>";

echo "<h2>Strängar</h2>";
var_dump("abc" == "abc");   
var_dump("abc" == "ABC");  
echo "<br>";

echo "<h2>Booleska värden</h2>";
var_dump(1 == true);   
var_dump(1 === true);   
var_dump(0 == false);    
var_dump(0 === false);   
echo "<br>";

echo "<h2>I en if-sats</h2>";
$alder = "18";
if ($alder === 18) {
    echo "Exakt 18 som heltal";
} else {
    echo "Inte samma typ, \$alder är en sträng";
}
?>