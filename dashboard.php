<?php
session_start();

// blocco accesso se non loggato
if(!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="container">

    <div class="card">

        <h1>Benvenuto <?php echo htmlspecialchars($user['nome']); ?></h1>

        <p>Ruolo: <?php echo htmlspecialchars($user['ruolo']); ?></p>

    </div>

</div>

</body>
</html>