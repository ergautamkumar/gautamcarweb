<?php
include "backend/db.php"; // $conn

if(isset($_POST['submit'])){

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Checkbox values (array → string)
    $car_types = "";
    if(!empty($_POST['car_type'])){
        $car_types = implode(", ", $_POST['car_type']);
    }

    $sql = "INSERT INTO car_leads 
            (name, phone, email, car_types, address)
            VALUES 
            ('$name', '$phone', '$email', '$car_types', '$address')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Form Submitted Successfully');</script>";
        echo "<script>window.location.href='index.php';</script>";
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>
