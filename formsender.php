<?php

require_once "main.php";

$conn = $con->con; // get the actual mysqli connection
    $clientfname = $_POST['clientfname'];
    $clientlname = $_POST['clientlname'];
    $street = $_POST['street'];
    $district = $_POST['district'];
    $contact   = $_POST['contact'];
    $price   = $_POST['price'];
    $fish_id   = $_POST['fish_id'];
     $quantity =$_POST["quantity"];
    // Safe query
    $sql = "INSERT INTO `trip`.`clientdata` (clientname,lname,street,district, phn) VALUES ('$clientfname', '$clientlname', '$street','$district',$contact)";
    mysqli_query($conn, $sql);

    //inserting in orders table
    $client_id=$conn->insert_id;
    $sql_order = "INSERT INTO `trip`.`orders` (client_id, total_amount, status)
    VALUES ($client_id, $price*$quantity, 'pending')";
    mysqli_query($conn,$sql_order);

//inserting in order_items table
$order_id=$conn->insert_id;
$sql_order = "INSERT INTO `trip`.`order_items` (order_id, fish_id, quantity,price)
VALUES ($order_id, $fish_id,$quantity,$price)";
mysqli_query($conn,$sql_order);
mysqli_close($conn);
?>
