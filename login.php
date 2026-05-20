<?php
session_start();
include 'includes/db.php';

$errore = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])) {

            $_SESSION['user'] = $user;

            header("Location: dashboard.php");
            exit();

        } else {
            $errore = "Password errata";
        }

    } else {
        $errore = "Utente non trovato";
    }
}
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- NAVBAR DIRETTA (NO INCLUDE) -->
<header>

    <h1>Centro Volonatriato Adozione Scimmie</h1>

    <nav>

        <a href="index.php">Home</a>
        <a href="register.php">Registrati</a>
        <a href="login.php">Login</a>
        <a href="monkeys.php">Scimmie</a>

    </nav>

</header>

<div class="container">

    <div class="card">

        <h1>Login</h1>

        <?php if($errore != ""): ?>
            <p><?php echo $errore; ?></p>
        <?php endif; ?>

        <form method="POST">

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Accedi</button>

        </form>

    </div>

</div>

</body>
</html>