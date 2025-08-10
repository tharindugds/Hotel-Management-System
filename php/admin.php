<?php
include 'config.php';
session_start();
$usermail="";
$usermail=$_SESSION['usermail'];
if($usermail == true){
}else{
  header("location: http://localhost/1/php/index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/pace-js@latest/pace.min.js"></script>
    <link rel="stylesheet" href="../css/flash.css">
    <title>Admin</title>
</head>

<body>
    <div id="mobileview">
        <h5>Admin panel doesn't show in mobile view</h4>
    </div>
    <nav class="uppernav">
        <div class="logo">
            <img class="newlogo" src="../image/logo.webp" alt="logo">
            <p>Azure Haven</p>
        </div>
        <div class="pagebtn active"><img src="../image/icon/dashboard.png"><p>&nbsp&nbsp&nbsp Dashboard</p></div>
        <div class="pagebtn"><img src="../image/icon/bed.png"><p>&nbsp&nbsp&nbsp Room Booking</p></div>
        <div class="pagebtn"><img src="../image/icon/wallet.png"><p>&nbsp&nbsp&nbsp Payment</p></div>            
        <div class="pagebtn"><img src="../image/icon/bedroom.png"><p>&nbsp&nbsp&nbsp Rooms</p></div>
        <div class="pagebtn"><img src="../image/icon/staff.png"><p>&nbsp&nbsp&nbsp Staff</p></div>
        <div class="logout">
        <a href="logout.php"><button class="btn btn-primary">Logout</button></a>
        </div>
    </nav>
    
    <div class="mainscreen">
        <iframe class="frames frame1 active" src="dashboard.php" frameborder="0"></iframe>
        <iframe class="frames frame2" src="roombook.php" frameborder="0"></iframe>
        <iframe class="frames frame3" src="payment.php" frameborder="0"></iframe>
        <iframe class="frames frame4" src="room.php" frameborder="0"></iframe>
        <iframe class="frames frame4" src="staff.php" frameborder="0"></iframe>
    </div>
</body>
<script src="../javascript/script.js"></script>
</html>
