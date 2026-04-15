<?php
include 'db.php';
if(!isset($_GET['tagId'])) die("No tagId provided");
$tagId = $_GET['tagId'];
$stmt = $conn->prepare("DELETE FROM animals WHERE tagId=?");
$stmt->bind_param("s",$tagId);
$stmt->execute();
header("Location:view_animals.php?deleted=1");
exit;
?>