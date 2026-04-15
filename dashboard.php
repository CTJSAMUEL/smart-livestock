<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Smart Livestock Dashboard</title>
<style>
body{font-family:Arial;margin:0;background:#f2f2f2;}
header{background:#4CAF50;color:white;padding:20px;text-align:center;}
.container{max-width:600px;margin:50px auto;text-align:center;}
a.link-btn{
    display:block;
    background:#4CAF50;
    color:white;
    padding:15px;
    margin:15px 0;
    text-decoration:none;
    border-radius:6px;
    font-size:18px;
}
a.link-btn:hover{background:#45a049;}
.logout{
    position:absolute;
    right:20px;
    top:20px;
    background:red;
    padding:10px;
    color:white;
    text-decoration:none;
}
</style>
</head>
<body>

<a href="logout.php" class="logout">Logout</a>

<header>
<h1>Smart Livestock Dashboard</h1>
</header>

<div class="container">
    <a class="link-btn" href="register_animal.php">Register Animal</a>
    <a class="link-btn" href="add_health.php">Add Health Record</a>
    <a class="link-btn" href="animals_list.php">Animals List</a>
    <a class="link-btn" href="fetch.php">Fetch Animal by Tag</a>
</div>

</body>
</html>