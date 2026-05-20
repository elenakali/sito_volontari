<?php
session_start();
include 'includes/db.php';

$result = $conn->query("SELECT * FROM scimmie");
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Scimmie</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>

    <h1>Centro Volontariato Adozione Scimmie</h1>

    <nav>

        <a href="/volontari_elena/index.php">Home</a>
        <a href="/volontari_elena/register.php">Registrati</a>
        <a href="/volontari_elena/login.php">Login</a>
        <a href="/volontari_elena/monkeys.php">Scimmie</a>
        <a href="/volontari_elena/donazioni.php">Donazioni</a>

    </nav>

</header>

<div class="container">

    <h2>Scimmie disponibili</h2>

    <?php if($result && $result->num_rows > 0): ?>

        <?php while($row = $result->fetch_assoc()): ?>

            <div class="card">

                <h3><?php echo $row['nome']; ?></h3>

                <p>Specie: <?php echo $row['specie']; ?></p>

                <p>Età: <?php echo $row['eta']; ?></p>

                <p><?php echo $row['descrizione']; ?></p>

                <!-- AZIONI SOLO SE LOGGATO -->
                <?php if(isset($_SESSION['user'])): ?>

                    <a href="adotta.php?id=<?php echo $row['id']; ?>">
                        🐒 Adotta a distanza
                    </a>

                <?php else: ?>

                    <p><i>Effettua login per adottare</i></p>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="card">
            <p>Nessuna scimmia presente nel database.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>