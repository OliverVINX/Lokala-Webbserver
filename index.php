<?php



$conn = new mysqli("localhost", "oliver", "ABC123_", "Samling"); //Connection

$sql = "INSERT INTO Konton (name, admin, age)
VALUES ('Tuva', '0', '9' )";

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
  
</body>
</html>