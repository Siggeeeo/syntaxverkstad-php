<?php

if (isset($_POST['spara'])) {
    $namn = htmlspecialchars($_POST['namn']);

    setcookie('namn', $namn, time() + 30);

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['radera'])) {
    setcookie('namn', '', time() - 3600);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Cookies</title>
</head>
<body>

    <h2>Cookies</h2>

    <?php if (isset($_COOKIE['namn'])): ?>
        <h3>Välkommen tillbaka, <?= htmlspecialchars($_COOKIE['namn']) ?>!</h3>
        <p>Namnet hämtades från $_COOKIE. Cookien försvinner efter 30 sekunder.</p>

        <form method="POST">
            <input type="submit" name="radera" value="Radera cookie">
        </form>

    <?php else: ?>
        <p>Ingen cookie hittades.</p>

        <form method="POST">
            <label>Ditt namn:</label>
            <input type="text" name="namn">
            <input type="submit" name="spara" value="Spara i cookie">
        </form>
    <?php endif; ?>

    <hr>
    <h3>Innehållet i $_COOKIE just nu</h3>
    <pre><?php print_r($_COOKIE); ?></pre>

</body>
</html>