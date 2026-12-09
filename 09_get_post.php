<?php

$getSvar = "";
if (isset($_GET['skicka'])) {
    $namn  = htmlspecialchars($_GET['namn']);
    $alder = htmlspecialchars($_GET['alder']);
    $farg  = htmlspecialchars($_GET['farg']);
    $getSvar = "Hej $namn, du är $alder år och gillar $farg.";
}

$postSvar = "";
if (isset($_POST['skicka'])) {
    $namn  = htmlspecialchars($_POST['namn']);
    $alder = htmlspecialchars($_POST['alder']);
    $farg  = htmlspecialchars($_POST['farg']);
    $postSvar = "Hej $namn, du är $alder år och gillar $farg.";
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>GET och POST</title>
</head>
<body>

    <h2>7.1 Formulär med GET</h2>
    <form method="GET">
        <label>Namn:</label> <input type="text" name="namn"><br>
        <label>Ålder:</label> <input type="text" name="alder"><br>
        <label>Favoritfärg:</label> <input type="text" name="farg"><br>
        <input type="submit" name="skicka" value="Skicka med GET">
    </form>
    <p style="color:blue;"><?= $getSvar ?></p>

    <hr>

    <h2>7.2 Formulär med POST</h2>
    <form method="POST">
        <label>Namn:</label> <input type="text" name="namn"><br>
        <label>Ålder:</label> <input type="text" name="alder"><br>
        <label>Favoritfärg:</label> <input type="text" name="farg"><br>
        <input type="submit" name="skicka" value="Skicka med POST">
    </form>
    <p style="color:green;"><?= $postSvar ?></p>

</body>
</html>