<?php

$fel = [];
$skickat = false;

if (isset($_POST['skicka'])) {
    $skickat = true;

    $namn  = trim($_POST['namn'] ?? '');
    $alder = $_POST['alder'] ?? '';
    $epost = $_POST['epost'] ?? '';

  
    if (empty($namn)) {
        $fel[] = "Namn måste fyllas i.";
    }

    if (filter_var($alder, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 120]]) === false) {
        $fel[] = "Ålder måste vara ett heltal mellan 1 och 120.";
    }

    if (filter_var($epost, FILTER_VALIDATE_EMAIL) === false) {
        $fel[] = "Ogiltig e-postadress.";
    }
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Säkerhet</title>
</head>
<body>

    <h2>8.1 Formulär</h2>

    <form method="POST">
        <label>Namn:</label> <input type="text" name="namn"><br>
        <label>Ålder:</label> <input type="text" name="alder"><br>
        <label>E-post:</label> <input type="text" name="epost"><br>
        <input type="submit" name="skicka" value="Skicka">
    </form>

    <?php if ($skickat): ?>

        <h2>9.1 Osäker utskrift (direkt)</h2>
        <p><?php echo $_POST['namn']; ?></p>

        <h2>9.2 Säker utskrift (htmlspecialchars)</h2>
        <p><?= htmlspecialchars($_POST['namn']) ?></p>

        <h2>9.4 Resultat</h2>
        <?php if (!empty($fel)): ?>
            <ul style="color:red;">
                <?php foreach ($fel as $f): ?>
                    <li><?= $f ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p style="color:green;">
                Tack <?= htmlspecialchars($namn) ?>!
                Du är <?= htmlspecialchars($alder) ?> år och din e-post är
                <?= htmlspecialchars($epost) ?>.
            </p>
        <?php endif; ?>

    <?php endif; ?>

    <hr>

    <h2>8.3 Hur funktionerna svarar</h2>
    <pre>
<?php
$tom = "";
$text = "hej";

echo "isset(\$tom):  "; var_dump(isset($tom));
echo "empty(\$tom):  "; var_dump(empty($tom));
echo "empty(\$text): "; var_dump(empty($text));

echo "filter_var('25', INT):     "; var_dump(filter_var("25", FILTER_VALIDATE_INT));
echo "filter_var('tjugo', INT):  "; var_dump(filter_var("tjugo", FILTER_VALIDATE_INT));
echo "filter_var('a@b.se', EMAIL): "; var_dump(filter_var("a@b.se", FILTER_VALIDATE_EMAIL));
echo "filter_var('ab.se', EMAIL):  "; var_dump(filter_var("ab.se", FILTER_VALIDATE_EMAIL));
?>
    </pre>

</body>
</html>