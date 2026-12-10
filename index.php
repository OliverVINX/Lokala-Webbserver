<?php

session_start();

$inmatat_lösenord = $_GET["password"]; // Assosiative array. //Nykeln är password. //Värdet är det som användaren skriver in i URL:en
$rätt_lösenord = "ABC123_"; //Detta är det rätta lösenordet

if(isset($_SESSION["logged_in"])){
           echo "Du är inloggad"; //Om användaren redan är inloggad eller loggar in så kommer detta meddelande att visas
} else {
  if(isset($_GET["password"])){
      if($inmatat_lösenord == $rätt_lösenord) { //Logga in användaren
            $_SESSION["logged_in"] = true;
           echo "Du har loggat in"; //Om användaren skriver in rätt lösenord så kommer detta meddelande att visas
        } else { 
            echo "Fel lösenord"; //Om användaren skriver in fel lösenord så kommer detta meddelande att visas
        }
      }else {
            echo "Vänligen skriv ditt lösenord"; //Om användaren inte skriver in något lösenord så kommer det meddelandet att visas
    }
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