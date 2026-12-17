<?php


$conn = new mysqli("localhost", "oliver", "ABC123_", "Samling"); //Connection

if($_SERVER["REQUEST_METHOD"] === "POST") {


$name = $_POST["name"];
$admin = $_POST["admin"];
$age = $_POST["age"];

$sql = "INSERT INTO Konton (name, admin, age)
VALUES ('$name', '$admin', '$age')";

$conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

<form action="register.php" method="POST">
  <input type="text" name="name" placeholder="Name">
  <input type="text" name="admin" placeholder="Admin">
  <input type="text" name="age" placeholder="Age">
  <button type="submit">REGISTER</button>
</form>  
</body>
</html>