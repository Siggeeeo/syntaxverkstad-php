<?php
session_start();
require 'modell.php';

if (!isset($_SESSION['inloggad'])) {
    header('Location: login.php');
    exit;
}

$bok = new Anteckningsbok(__DIR__ . '/data/anteckningar.txt');
$fel = "";

if (isset($_POST['spara_namn'])) {
    $nyttNamn = trim($_POST['visningsnamn'] ?? '');

    if ($nyttNamn === '' || strlen($nyttNamn) > 30) {
        $fel = "Visningsnamnet måste vara 1 till 30 tecken.";
    } else {
        setcookie('visningsnamn', $nyttNamn, time() + 60 * 60 * 24 * 30);
        header('Location: index.php');
        exit;
    }
}

$visningsnamn = $_COOKIE['visningsnamn'] ?? $_SESSION['username'];

if (isset($_POST['spara_anteckning'])) {
    $text = trim($_POST['text'] ?? '');

    if ($text === '') {
        $fel = "Anteckningen får inte vara tom.";
    } elseif (strlen($text) > 500) {
        $fel = "Anteckningen får vara max 500 tecken.";
    } else {
       
        $bok->spara(new Anteckning($text, $visningsnamn));
        header('Location: index.php');
        exit;
    }
}

$anteckningar = $bok->hamtaAlla();
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Mina anteckningar</title>
</head>
<body>

    <h1>Hej <?= htmlspecialchars($visningsnamn) ?>!</h1>
    <a href="logout.php">Logga ut</a>

    <?php if ($fel): ?>
        <p style="color:red;"><?= $fel ?></p>
    <?php endif; ?>

    <h2>Ny anteckning</h2>
    <form method="POST">
        <textarea name="text" rows="4" cols="50"></textarea><br>
        <input type="submit" name="spara_anteckning" value="Spara">
    </form>

    <h2>Inställningar</h2>
    <form method="POST">
        <label>Visningsnamn:</label>
        <input type="text" name="visningsnamn" value="<?= htmlspecialchars($visningsnamn) ?>">
        <input type="submit" name="spara_namn" value="Spara namn">
    </form>

    <h2>Alla anteckningar (<?= count($anteckningar) ?>)</h2>

    <?php if (empty($anteckningar)): ?>
        <p>Inga anteckningar än.</p>
    <?php endif; ?>

    <?php foreach ($anteckningar as $a): ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <small>
                <?= htmlspecialchars($a->getForfattare()) ?>,
                <?= htmlspecialchars($a->getDatum()) ?>
            </small>
            <p><?= nl2br(htmlspecialchars($a->getText())) ?></p>
        </div>
    <?php endforeach; ?>

</body>
</html>