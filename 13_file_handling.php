<?php

$mapp = __DIR__ . '/media';
$fil  = $mapp . '/anteckningar.txt';
$test = $mapp . '/lagen_test.txt';

if (!is_dir($mapp)) {
    mkdir($mapp);
}

function lasFil($sokvag) {
    clearstatcache();
    if (!file_exists($sokvag) || filesize($sokvag) === 0) {
        return "";
    }
    $handtag = fopen($sokvag, 'r');
    $innehall = fread($handtag, filesize($sokvag));
    fclose($handtag);
}

if (isset($_POST['spara'])) {
    $text = trim($_POST['text'] ?? '');

    if ($text !== '') {
        $handtag = fopen($fil, 'a');
        fwrite($handtag, $text . PHP_EOL);
        fclose($handtag);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (!file_exists($fil)) {
    $handtag = fopen($fil, 'w');
    fwrite($handtag, "Anna" . PHP_EOL . "Örjan" . PHP_EOL . "Sture" . PHP_EOL);
    fclose($handtag);
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Filhantering</title>
</head>
<body>

    <h2>13.3 Innehållet i anteckningar.txt</h2>
    <ul>
        <?php
        $rader = explode(PHP_EOL, trim(lasFil($fil)));
        foreach ($rader as $rad):
        ?>
            <li><?= htmlspecialchars($rad) ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>13.4 Lägg till en rad</h2>
    <form method="POST">
        <input type="text" name="text">
        <input type="submit" name="spara" value="Spara i filen">
    </form>

    <hr>

    <h2>13.2 Skillnaden mellan w och a</h2>
    <?php

    $h = fopen($test, 'w');
    fwrite($h, "Första raden" . PHP_EOL);
    fclose($h);
    echo "<b>Efter w:</b><pre>" . lasFil($test) . "</pre>";

    $h = fopen($test, 'a');
    fwrite($h, "Andra raden" . PHP_EOL);
    fclose($h);
    echo "<b>Efter a:</b><pre>" . lasFil($test) . "</pre>";

    $h = fopen($test, 'w');
    fwrite($h, "Allt det gamla är borta" . PHP_EOL);
    fclose($h);
    echo "<b>Efter w igen:</b><pre>" . lasFil($test) . "</pre>";
    ?>

</body>
</html>