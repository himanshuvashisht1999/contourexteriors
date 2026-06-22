<?php
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mail = new PHPMailer(true);

    try {
        // --- Hostinger SMTP Server Settings ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.office365.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info@contourexteriors.com.au';
        $mail->Password   = 'Lak20204727r@';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // --- Email Headers ---
        $mail->setFrom('info@contourexteriors.com.au', 'Contour Exteriors');
        $mail->addAddress('info@contourexteriors.com.au');
        $name  = strip_tags(trim($_POST['name']));
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($email, $name);
        }

        // --- Attachment ---
        if (isset($_FILES['fileUpload']) && $_FILES['fileUpload']['error'] == UPLOAD_ERR_OK) {
            $mail->addAttachment($_FILES['fileUpload']['tmp_name'], $_FILES['fileUpload']['name']);
        }

        // --- Content ---
        $mail->isHTML(true);
        $name            = strip_tags(trim($_POST['name']));
        $email           = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $phone           = strip_tags(trim($_POST['phone']));
        $project_address = strip_tags(trim($_POST['project_address']));
        $service         = isset($_POST['service']) ? strip_tags($_POST['service']) : "Not Selected";
        $message         = nl2br(strip_tags(trim($_POST['message'])));

        // --- Logic for Gates ---
        $require_gates = isset($_POST['require_gates']) ? "Yes" : "No";
        $gate_count    = (!empty($_POST['gate_count'])) ? strip_tags($_POST['gate_count']) : "N/A";

        $mail->Subject = "New Quote Request from $name";
        
        // --- Updated Email Body with Address and Gates ---
        $mail->Body    = "<h3>New Quote Request Details:</h3>
                          <hr>
                          <b>Customer Name:</b> $name<br>
                          <b>Customer Email:</b> $email<br>
                          <b>Phone:</b> $phone<br>
                          <b>Project Address:</b> $project_address<br>
                          <b>Service Requested:</b> $service<br>
                          <hr>
                          <b>Require Gates:</b> $require_gates<br>
                          <b>Number of Gates:</b> $gate_count<br>
                          <hr>
                          <b>Message:</b><br>$message";

        $mail->send();
        echo json_encode(["status" => "success", "message" => "Success! Your request has been sent."]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Error: {$mail->ErrorInfo}"]);
    }
}
?>