<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "oliver", "ABC123_", "Samling"); //Connection

$name = $_POST["name"];
$age = $_POST["age"];

$sql = "INSERT INTO Konton (name, age)
VALUES ('$name', '$age')";

$conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

<form action="index.php" method="POST">
  <input type="text" name="name">
  <input type="text" name="age">
  <button type="submit">REGISTER</button>
</form>  
</body>
</html>