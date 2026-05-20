<?php
include 'includes/auth.php';
include 'includes/db.php';

if($_SESSION['user']['ruolo'] != 'admin') {
    die("Accesso negato");
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $specie = $_POST['specie'];
    $eta = $_POST['eta'];
    $descrizione = $_POST['descrizione'];

    $sql = "INSERT INTO monkeys(nome, specie, eta, descrizione)
            VALUES('$nome','$specie','$eta','$descrizione')";

    if($conn->query($sql)) {
        echo "Scimmia aggiunta";
    }
}
?>

<link rel="stylesheet" href="css/style.css">
<div class="container">

    <div class="card">

        <h2>Aggiungi Scimmia</h2>

        <form method="POST">

            <input type="text" name="nome" placeholder="Nome" required>

            <input type="text" name="specie" placeholder="Specie" required>

            <input type="number" name="eta" placeholder="Età" required>

            <textarea name="descrizione" placeholder="Descrizione"></textarea>

            <button type="submit">Salva</button>

        </form>

    </div>
    </div>