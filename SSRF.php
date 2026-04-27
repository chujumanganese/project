<?php
require_once "../configs/db.php";
// API TO LOAD IMAGES

// DANGEROUS: Directly uses URL path as command
$cmd = $_SERVER['REQUEST_URI'];  // Gets "/ping -c 1 10.0.0.1"
$parts = explode('/', rtrim($cmd, '/'));
$lastPart = end($parts);         // "ping -c 1 10.0.0.1"


if(str_contains($cmd, "Account_balance")){ /* IBE tested API */

    $result = mysqli_query($conn, "SELECT * FROM userinfo JOIN balance ON balance.AccNo = userinfo.AccNo WHERE balance.AccNo = '$lastPart'");
    $row = mysqli_fetch_assoc($result);

    if($row){
        echo "$" . number_format($row['Balance']) ."/". $row['Name'] ."/". $row['Email'];
        exit();
    }else{
        exit("$0.00/No name/Email not found");
    }
}

?>