<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$scimmia_id = $_GET['id'];

$stmt = $conn->prepare(
    "INSERT INTO adozioni(user_id, scimmia_id) VALUES (?, ?)"
);

$stmt->bind_param("ii", $user_id, $scimmia_id);

$stmt->execute();

header("Location: monkeys.php");
exit();
?>