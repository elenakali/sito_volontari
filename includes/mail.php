<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// collegamento librerie PHPMailer
require_once __DIR__ . '/../PHPMailer/PHPMailer/src/Exception.php';

require_once __DIR__ . '/../PHPMailer/PHPMailer/src/PHPMailer.php';

require_once __DIR__ . '/../PHPMailer/PHPMailer/src/SMTP.php';

function inviaEmail($destinatario, $nome) {

    $mail = new PHPMailer(true);

    try {

        // configurazione SMTP Gmail
        $mail->isSMTP();

        $mail->Host = 'smtp.gmail.com';

        $mail->SMTPAuth = true;

        // tua gmail
        $mail->Username = 'elenakali2007@gmail.com';

        // password app gmail
        $mail->Password = 'pqzjzgztfptwyhkq';

        $mail->SMTPSecure = 'tls';

        $mail->Port = 587;

        // mittente
        $mail->setFrom(
            'elenakali2007@gmail.com',
            'Centro Adozione Scimmie'
        );

        // destinatario
        $mail->addAddress(
            $destinatario,
            $nome
        );

        // email html
        $mail->isHTML(true);

        // titolo
        $mail->Subject =
        'Benvenuto nel Centro Adozione Scimmie 🐒';

        // contenuto
        $mail->Body =
        '
        <h1>Benvenuto '.$nome.' 🐒</h1>

        <p>
            Grazie per esserti registrato
            al nostro centro di volontariato.
        </p>

        <p>
            Con il tuo supporto possiamo aiutare
            molte scimmie in difficoltà.
        </p>
        ';

        // invio
        $mail->send();

        return true;

    } catch (Exception $e) {

        echo $mail->ErrorInfo;

        return false;
    }
}
?>