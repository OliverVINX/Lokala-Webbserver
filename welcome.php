<?php
session_start();

if (!isset($_SESSION["registered_username"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Välkommen</title>
</head>
<body>
    <h1>Välkommen</h1>
</body>
</html>
