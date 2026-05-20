<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

include 'includes/db.php';
include 'includes/mail.php';

$messaggio = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    // controllo email già esistente
    $check = $conn->prepare(
        "SELECT id FROM users WHERE email = ?"
    );

    $check->bind_param("s", $email);

    $check->execute();

    $result = $check->get_result();

    if($result->num_rows > 0) {

        $messaggio = "Email già registrata";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO users(nome, email, password)
            VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            "sss",
            $nome,
            $email,
            $password
        );

        if($stmt->execute()) {

            // invio email reale
            $emailInviata = inviaEmail($email, $nome);

            if($emailInviata) {

                $messaggio =
                "Registrazione completata. Controlla la tua email 📧";

            } else {

                $messaggio =
                "Registrazione completata ma email non inviata";
            }

        } else {

            $messaggio = "Errore registrazione";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registrazione</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

    <h1>Centro Volontariato Adozione Scimmie</h1>

    <nav>

        <a href="index.php">Home</a>

        <a href="register.php">Registrati</a>

        <a href="login.php">Login</a>

        <a href="monkeys.php">Scimmie</a>

        <a href="donazioni.php">Donazioni</a>

    </nav>

</header>

<div class="container">

    <div class="card">

        <h1>Registrazione</h1>

        <p>
            Unisciti alla nostra missione per aiutare
            le scimmie salvate da traffici illegali
            e situazioni di pericolo 🐒
        </p>

        <?php if($messaggio != ""): ?>

            <p>
                <?php echo $messaggio; ?>
            </p>

        <?php endif; ?>

        <form method="POST">

            <input
                type="text"
                name="nome"
                placeholder="Inserisci nome"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Inserisci email"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Inserisci password"
                required
            >

            <button type="submit">

                Registrati

            </button>

        </form>

    </div>

</div>

</body>
</html>