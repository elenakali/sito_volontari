<?php

$host = "localhost";

$user = "root";

$pass = "";

$db = "adozione_scimmie";

$conn = new mysqli(
    $host,
    $user,
    $pass,
    $db
);

if($conn->connect_error) {

    die(
        "Errore connessione database: "
        . $conn->connect_error
    );
}
?>