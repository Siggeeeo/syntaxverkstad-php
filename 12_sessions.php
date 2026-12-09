<?php

session_start();

$fel = "";

if (isset($_POST['logga_in'])) {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'] ?? '';

    if ($username === 'Jane' && $password === 'Doe') {

        $_SESSION['username'] = $username;
        $_SESSION['inloggad'] = true;

        header('Location: anotherfolder/loginpage.php');
        exit;
    } else {
        $fel = "Fel användarnamn eller lösenord.";
    }
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Logga in</title>
</head>
<body>

    <h2>Logga in</h2>
    <p>Demokonto: <b>Jane</b> / <b>Doe</b></p>

    <?php if (isset($_SESSION['inloggad'])): ?>
        <p>Du är redan inloggad som <?= $_SESSION['username'] ?>.</p>
        <a href="anotherfolder/loginpage.php">Gå till den skyddade sidan</a>
    <?php else: ?>
        <form method="POST">
            <label>Användarnamn:</label><br>
            <input type="text" name="username"><br>
            <label>Lösenord:</label><br>
            <input type="password" name="password"><br><br>
            <input type="submit" name="logga_in" value="Logga in">
        </form>
        <p style="color:red;"><?= $fel ?></p>
    <?php endif; ?>

    <hr>

    <h3>Sessionen just nu</h3>
    <p>Sessions-ID: <?= session_id() ?></p>
    <pre><?php print_r($_SESSION); ?></pre>

</body>
</html>