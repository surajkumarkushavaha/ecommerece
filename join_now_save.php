<?php
include "db_connect.php";
// Get form data
if(isset($_POST['submit'])){
 $full_name = $_POST['name'];
$email     = $_POST['email'];
$password  = $_POST['password'];
$source    = isset($_POST['source']) ? $_POST['source'] : NULL;
$subscribe = isset($_POST['subscribe']) ? 1 : 0;

// Optional: hash password (recommended even if not required)
$password = password_hash($password, PASSWORD_DEFAULT);

// Insert query (NO prepared statements)
$sql = "INSERT INTO join_now_data 
        (full_name, email, password, source, subscribe)
        VALUES 
        ('$full_name', '$email', '$password', '$source', '$subscribe')";

if (mysqli_query($conn, $sql)) {
    //echo "Registration successful!";
    echo "
            <!DOCTYPE html>
            <html>
            <head>
                <meta http-equiv='refresh' content='2;url=http://localhost/ecommerece/' />
            </head>
            <body>
                <h3 style='color:green; text-align:center'>
                    Registration Successfully!<br>
                    You will be redirected to Home Page in 2 seconds...
                </h3>
            </body>
            </html>
            ";
} else {
    echo "Error: " . mysqli_error($conn);
}
}
mysqli_close($conn);
?>
