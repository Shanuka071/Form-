<?php
    $fullname=$_POST['fullname'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $message=$_POST['message'];
    
    //Database connection
    $conn = new mysqli('localhost','root','','form');
    if($conn->connect_error){
        die('Connection Failed : '.$conn->connect_error);
    }else{
    $stmt = $conn->prepare("INSERT INTO customer_form(fullname,email,phone,message) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$fullname,$email,$phone,$message);
    $stmt->execute();
    echo "Your message has been sent successfully!";
    $stmt->close();
    $conn->close();
    
    }
?>