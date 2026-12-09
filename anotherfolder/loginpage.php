<?php
session_start();

if (!isset($_SESSION['inloggad']) || $_SESSION['inloggad'] !== true) {
    header('Location: ../12_sessions.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Skyddad sida</title>
</head>
<body>

    <h2>Välkommen, <?= $_SESSION['username'] ?>!</h2>
    <p>Det här är en skyddad sida. Bara inloggade ser den.</p>

    <p>Sessions-ID: <?= session_id() ?></p>

    <a href="../12_sessions.php">Tillbaka</a> |
    <a href="logout.php">Logga ut</a>

</body>
</html>