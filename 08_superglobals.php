<?php

echo "<h2>6.1 Fem värden ur \$_SERVER</h2>";
?>

<table border="1">
    <tr><th>Nyckel</th><th>Värde</th><th>Betyder</th></tr>
    <tr>
        <td>HTTP_HOST</td>
        <td><?= $_SERVER['HTTP_HOST'] ?></td>
        <td>Adressen sidan körs på</td>
    </tr>
    <tr>
        <td>SERVER_SOFTWARE</td>
        <td><?= $_SERVER['SERVER_SOFTWARE'] ?></td>
        <td>Vilken webbserver och PHP-version som används</td>
    </tr>
    <tr>
        <td>DOCUMENT_ROOT</td>
        <td><?= $_SERVER['DOCUMENT_ROOT'] ?></td>
        <td>Mappen på servern där webbplatsen ligger (htdocs)</td>
    </tr>
    <tr>
        <td>PHP_SELF</td>
        <td><?= $_SERVER['PHP_SELF'] ?></td>
        <td>Sökvägen till filen som körs just nu</td>
    </tr>
    <tr>
        <td>REQUEST_TIME</td>
        <td><?= date('Y-m-d H:i:s', $_SERVER['REQUEST_TIME']) ?></td>
        <td>När förfrågan kom in till servern</td>
    </tr>
</table>

<?php
echo "<h2>6.2 Tre viktiga värden</h2>";

echo "<b>HTTP_USER_AGENT:</b> " . $_SERVER['HTTP_USER_AGENT'] . "<br>";
echo "Vilken webbläsare och vilket operativsystem besökaren använder.<br><br>";

echo "<b>REQUEST_METHOD:</b> " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "Hur sidan begärdes, oftast GET eller POST.<br><br>";

echo "<b>REMOTE_ADDR:</b> " . $_SERVER['REMOTE_ADDR'] . "<br>";
echo "Besökarens IP-adress. Lokalt i XAMPP blir den ::1 eller 127.0.0.1.<br>";



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "Sidan begärdes med <b>POST</b> (du tryckte på knappen).";
} else {
    echo "Sidan begärdes med <b>GET</b> (vanlig sidladdning).";
}
?>

<form method="POST">
    <br>
    <input type="submit" value="Skicka med POST">
</form>