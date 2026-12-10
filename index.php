<?php

$inmatat_lösenord = $_GET["password"]; // Assosiative array. //Nykeln är password. //Värdet är det som användaren skriver in i URL:en
$rätt_lösenord = "ABC123_"; //Detta är det rätta lösenordet

if($inmatat_lösenord == $rätt_lösenord) {
    //Logga in användaren
    echo "Du har loggat in";
} else {
  echo "Fel lösenord";

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Local_Webbserver</title>
</head>
<body>
  
</body>
</html>