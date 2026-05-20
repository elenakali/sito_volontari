<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$messaggio = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user']['id'];
    $importo = $_POST['importo'];
    $testo = $_POST['messaggio'];

    $stmt = $conn->prepare(
        "INSERT INTO donazioni(user_id, importo, messaggio)
        VALUES (?, ?, ?)"
    );

    $stmt->bind_param("ids", $user_id, $importo, $testo);

    $stmt->execute();

    $messaggio = "Donazione registrata, grazie ❤️";
}
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Donazioni</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="container">

    <div class="card">

        <h1>Supporta le scimmie 🐒</h1>

        <p><?php echo $messaggio; ?></p>

        <form method="POST">

            <input type="number" name="importo" placeholder="Importo €" required>

            <textarea name="messaggio" placeholder="Messaggio (opzionale)"></textarea>

            <button type="submit">Dona</button>

        </form>

    </div>

</div>

</body>
</html>