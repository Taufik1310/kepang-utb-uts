<?php

include __DIR__ . '/../../config.php';


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Kirim ke email
    $to = "taufikupik1310@gmail.com";
    $headers = "From: $email";

    $body = "
    Nama    : $name
    Email   : $email
    Subjek  : $subject

    Pesan:
    $message
    ";

    // mail($to, $subject, $body, $headers);

    echo "<script>
            alert('Pesan berhasil dikirim!');
            window.location.href = '" . BASEURL . "/pages/kontak.php';
        </script>";
}
