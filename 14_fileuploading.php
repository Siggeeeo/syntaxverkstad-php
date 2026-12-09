<?php

$mapp = __DIR__ . '/media';
if (!is_dir($mapp)) {
    mkdir($mapp);
}

$meddelande = "";
$bild = "";

if (isset($_POST['ladda_upp'])) {

    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";

    $fil = $_FILES['media'];

    if ($fil['error'] === UPLOAD_ERR_NO_FILE) {
        $meddelande = '<p style="color:red;">Välj en fil först.</p>';
    }
    
    elseif ($fil['error'] !== UPLOAD_ERR_OK) {
        $meddelande = '<p style="color:red;">Något gick fel vid uppladdningen.</p>';
    }
    
    elseif ($fil['size'] > 2000000) {
        $meddelande = '<p style="color:red;">För stor fil. Max 2 MB.</p>';
    }
    else {
        
        $tillatna = ['png', 'jpg', 'jpeg', 'gif'];
        $andelse = strtolower(pathinfo($fil['name'], PATHINFO_EXTENSION));

        $arBild = getimagesize($fil['tmp_name']) !== false;

        if (!in_array($andelse, $tillatna) || !$arBild) {
            $meddelande = '<p style="color:red;">Bara riktiga bilder (png, jpg, gif) är tillåtna.</p>';
        } else {

            $nyttNamn = uniqid('bild_') . '.' . $andelse;

            if (move_uploaded_file($fil['tmp_name'], $mapp . '/' . $nyttNamn)) {
                $meddelande = '<p style="color:green;">Bilden laddades upp!</p>';
                $bild = 'media/' . $nyttNamn;
            } else {
                $meddelande = '<p style="color:red;">Kunde inte spara filen.</p>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Filuppladdning</title>
</head>
<body>

    <h2>Ladda upp en bild</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="media">
        <input type="submit" name="ladda_upp" value="Ladda upp">
    </form>

    <?= $meddelande ?>

    <?php if ($bild): ?>
        <img src="<?= $bild ?>" width="300" alt="Uppladdad bild">
    <?php endif; ?>

</body>
</html>