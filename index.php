<?php
$name = 'Thanaasilan';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <h2>My name is <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h2>


    <hr>
    <p>This is the end.</p>
</body>
</html>