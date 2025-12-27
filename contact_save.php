<?php 
// include "db_connect.php";
// if(isset($_POST['submit'])){
//   $fname=$_POST['fname'];
//   $email=$_POST['email'];
//   $phone=$_POST['phone'];
//   $msg=$_POST['msg'];
//  $sql = "INSERT INTO contact_form_data (fname, email, phone, message)
//             VALUES ('$fname', '$email', '$phone', '$msg')";
//     if (mysqli_query($conn, $sql)) {
//         echo "Data saved successfully!";
//     } else {
//         echo "Error: " . mysqli_error($conn);
//     }
//     mysqli_close($conn);
// }
?>
<?php
include "db_connect.php";

if (isset($_POST['submit'])) {

    $fname = $_POST['fname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $msg   = $_POST['msg'];

    $sql = "INSERT INTO contact_form_data (fname, email, phone, message)
            VALUES ('$fname', '$email', '$phone', '$msg')";

    if (mysqli_query($conn, $sql)) {

        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <meta http-equiv='refresh' content='5;url=http://localhost/ecommerece/' />
            <title>Success</title>
        </head>
        <body>
            <h3 style='color:green; text-align:center; margin-top:50px;'>
                info. saved Successfully!<br>
                You will be redirected to Home Page in 5 seconds...
            </h3>
        </body>
        </html>
        ";

    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>


