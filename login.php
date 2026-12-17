<?php
session_start();

$conn = new mysqli("localhost", "oliver", "ABC123_", "Samling"); //Connection

if($_SERVER["REQUEST_METHOD"] === "POST") {

$name = $_POST["name"];
$admin = $_POST["admin"];
$age = $_POST["age"];

$sql = "SELECT * FROM Konton";
        WHERE name = '$name'
        AND admin = '$admin'
        AND age = '$age';
$result = $conn->query($sql);

echo $result->num_rows;
if($result->num_rows === 1) {
  $_SESSION["logged_in"] = true;
  echo "Du har loggat in!";
}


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

<form action="login.php" method="POST">
  <input type="text" name="name" placeholder="Name">
  <input type="text" name="admin" placeholder="Admin">
  <input type="text" name="age" placeholder="Age">
  <button type="submit">LOGIN</button>
</form>  
</body>
</html>