<?php
session_start();

if (isset($_SESSION['inloggad'])) {
    header('Location: index.php');
    exit;
}

$fel = "";

if (isset($_POST['logga_in'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === 'demo' && $password === 'demo123') {
        session_regenerate_id(true);  
        $_SESSION['inloggad'] = true;
        $_SESSION['username'] = $username;

        header('Location: index.php');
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
    <h1>Personlig anteckningssida</h1>
    <h2>Logga in</h2>
    <p>Demokonto: <b>demo</b> / <b>demo123</b></p>

    <form method="POST">
        <label>Användarnamn:</label><br>
        <input type="text" name="username"><br>
        <label>Lösenord:</label><br>
        <input type="password" name="password"><br><br>
        <input type="submit" name="logga_in" value="Logga in">
    </form>

    <p style="color:red;"><?= $fel ?></p>
</body>
</html>