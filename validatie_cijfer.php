<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Validatie cijfer</title>
</head>
<body>

<?php

$aantal = 10;



if (is_numeric($aantal)) {
    echo "<p>Correct ingevoerd.</p>";
} else {
    echo "<p>Voer een geldig getal in.</p>";
}

?>

</body>
</html>