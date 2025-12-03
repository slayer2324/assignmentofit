<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<p style='color:red;'>Invalid email format!</p>";
    } else {
        $mail = new PHPMailer(true);

        try {
            // SMTP Settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.mailtrap.io';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'YOUR_MAILTRAP_USERNAME';  
            $mail->Password   = 'YOUR_MAILTRAP_PASSWORD';  
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 2525;

            // Email settings
            $mail->setFrom('newsletter@example.com', 'Newsletter Bot');
            $mail->addAddress($email);
            $mail->Subject = "Subscription Successful";
            $mail->Body    = "Thank you for subscribing to our newsletter!";

            $mail->send();
            $message = "<p style='color:green;'>Subscription successful! Confirmation email sent.</p>";
        } catch (Exception $e) {
            $message = "<p style='color:red;'>Message could not be sent. Error: {$mail->ErrorInfo}</p>";
        }
    }
}
?>

<form method="POST">
    <label>Email:</label><br>
    <input type="text" name="email"><br><br>
    <button type="submit">Subscribe</button>
</form>

<?php
echo $message;
?>
