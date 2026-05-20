<?php
include 'includes/auth.php';
include 'includes/db.php';

if($_SESSION['user']['ruolo'] != 'admin') {
    die("Accesso negato");
}

$id = $_GET['id'];

$stmt = $conn->prepare(
    "SELECT * FROM scimmie WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$scimmia = $result->fetch_assoc();

$messaggio = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $specie = $_POST['specie'];
    $eta = $_POST['eta'];
    $descrizione = $_POST['descrizione'];

    $update = $conn->prepare(
        "UPDATE scimmie
        SET nome = ?,
            specie = ?,
            eta = ?,
            descrizione = ?
        WHERE id = ?"
    );

    $update->bind_param(
        "ssisi",
        $nome,
        $specie,
        $eta,
        $descrizione,
        $id
    );

    if($update->execute()) {

        $messaggio = "Scimmia aggiornata correttamente";

        header("Refresh:2; url=monkeys.php");

    } else {

        $messaggio = "Errore aggiornamento";
    }
}
?>

<!DOCTYPE html>
<html lang="it">

<head>

    <meta charset="UTF-8">

    <title>Modifica Scimmia</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="container">

    <div class="card">

        <h1>Modifica Scimmia</h1>

        <p><?php echo $messaggio; ?></p>

        <form method="POST">

            <input
                type="text"
                name="nome"
                value="<?php echo $scimmia['nome']; ?>"
                required
            >

            <input
                type="text"
                name="specie"
                value="<?php echo $scimmia['specie']; ?>"
                required
            >

            <input
                type="number"
                name="eta"
                value="<?php echo $scimmia['eta']; ?>"
                required
            >

            <textarea
                name="descrizione"
                required
            ><?php echo $scimmia['descrizione']; ?></textarea>

            <button type="submit">
                Aggiorna
            </button>

        </form>

    </div>

</div>

</body>
</html>