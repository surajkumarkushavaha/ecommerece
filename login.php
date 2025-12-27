<?php
session_start();
include "db_connect.php";

if(isset($_POST['submit'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 1. Only search by email
    $sql = "SELECT * FROM join_now_data WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
       
        // 2. Use password_verify to compare plain text input with the hash
        if(password_verify($password, $row['password'])){
            $_SESSION['email'] = $email;
            header('Location: dashboard.php');
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No account found with that email.";
    }
}
?>