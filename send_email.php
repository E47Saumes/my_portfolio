

<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = htmlspecialchars($_POST['fullname']);
    $email    = htmlspecialchars($_POST['email']);
    $phone    = htmlspecialchars($_POST['phone']);
    $message  = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {

        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'lesagelelion@gmail.com';
        $mail->Password   = 'jcgu aaxz yqrc bbf';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender
        $mail->setFrom('lesagelelion@gmail.com', 'Portfolio Website');

        // Receiver
        $mail->addAddress('lesagelelion@gmail.com');

        // Reply to visitor
        $mail->addReplyTo($email, $fullname);

        // Email
        $mail->isHTML(true);
        $mail->Subject = "New Portfolio Contact Message";

        $mail->Body = "
            <h2>New Message from Portfolio</h2>

            <p><strong>Name:</strong> {$fullname}</p>

            <p><strong>Email:</strong> {$email}</p>

            <p><strong>Phone:</strong> {$phone}</p>

            <p><strong>Message:</strong></p>

            <p>{$message}</p>
        ";

        $mail->send();

        echo "<script>
            alert('Message sent successfully!');
            window.location.href='index.html';
        </script>";

    } catch (Exception $e) {

        echo "Message could not be sent.<br>";
        echo $mail->ErrorInfo;

    }

}
?>