<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if(isset($_POST['submit'])){
 $name=$_POST['fname'];
 $email=$_POST['email'];
 $phone=$_POST['phone'];
 $message=$_POST['msg'];

 $body_message = "
<h3>Registration Details</h3>
<table border='1' cellspacing='0' cellpadding='10'>
    <tr><th>Name</th><td>$name</td></tr>
    <tr><th>Email</th><td>$email</td></tr>
    <tr><th>Phone</th><td>$phone</td></tr>
    <tr><th>Message</th><td>$message</td></tr>
</table>
";

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; 
    $mail->SMTPAuth   = true;
    $mail->Username   = 'surajkrkushavaha@gmail.com'; 
    $mail->Password   = 'zhdm jtun zvko yxeg';   
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;
    $mail->addAddress("surajmca2022_93@ncrdsims.edu.in");  
    $mail->isHTML(true);
    $mail->Subject = "Registration Successful!";
    $mail->Body    = $body_message;
    $mail->send();
   // echo "<h3 style='color:green; text-align:center'>Mail Sent Successfully!</h3>";
    echo "
            <!DOCTYPE html>
            <html>
            <head>
                <meta http-equiv='refresh' content='5;url=http://localhost/ecommerece/' />
            </head>
            <body>
                <h3 style='color:green; text-align:center'>
                    Mail Sent Successfully!<br>
                    You will be redirected to Home Page in 5 seconds...
                </h3>
            </body>
            </html>
            ";
} catch (Exception $e) {
    echo "<h3 style='color:red; text-align:center'>Mail Error: {$mail->ErrorInfo}</h3>";
}
}else{
    echo "<h1>Somethig Went Wrong.</h1>";
}
?>
