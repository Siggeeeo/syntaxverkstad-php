<?php

function dividera($a, $b) {
    if ($b == 0) {
        throw new Exception("Det går inte att dela med 0!");
    }
    return $a / $b;
}

echo "<h2>15.1 try, catch och throw</h2>";

try {
    echo "10 / 2 = " . dividera(10, 2) . "<br>";
    echo "10 / 0 = " . dividera(10, 0) . "<br>";  
    echo "Den här raden körs ALDRIG<br>";
}
catch (Exception $e) {
    echo "<span style='color:red;'>Fel: " . $e->getMessage() . "</span><br>";
}
finally {
    echo "finally körs alltid.<br>";
}


echo "<h2>15.2 Utan try/catch</h2>";
echo "Ta bort // på raden nedan och ladda om sidan:<br>";

echo "<h2>15.3 Programmet fortsätter</h2>";

function kollaAlder($alder) {
    if (!is_numeric($alder)) {
        throw new Exception("'$alder' är inte ett tal.");
    }
    if ($alder < 0) {
        throw new Exception("Ålder kan inte vara negativ.");
    }
    return "Ålder $alder är okej.";
}

$testvarden = [18, "tjugo", -5, 42];

foreach ($testvarden as $varde) {
    try {
        echo kollaAlder($varde) . "<br>";
    }
    catch (Exception $e) {
        echo "<span style='color:red;'>Fel: " . $e->getMessage() . "</span><br>";
    }
}

echo "<br><b>Klart!</b> Alla fyra värden testades, trots två fel.";
?>