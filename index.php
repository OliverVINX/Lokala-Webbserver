<?php



$conn = new mysqli("localhost", "oliver", "ABC123_", "Samling"); //Connection

$username = $_POST["name"];
$admin = $_POST["admin"];
$age = $_POST["age"];

$sql = "INSERT INTO Konton (name, admin, age)
VALUES ('$username', '$admin', '$age')";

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
  <input type="text" name="admin">
  <input type="text" name="age">
  <button type="submit">REGISTER</button>
</form>  
</body>
</html>