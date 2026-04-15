<?php
$host="localhost"; $user="root"; $pass=""; $dbname="livestock";
$conn = new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if(isset($_POST['insertHealth'])){
    $tagIdH=$_POST['tagIdH']; $type=$_POST['type']; $startDate=$_POST['startDate']; $endDate=$_POST['endDate'];
    $nextEventDate=$_POST['nextEventDate']; $notes=$_POST['notes']; $vetName=$_POST['vetName']; $vetContact=$_POST['vetContact'];
    $stmt=$conn->prepare("INSERT INTO healthrecords(tagId,type,startDate,endDate,nextEventDate,notes,vetName,vetContact) VALUES(?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssss",$tagIdH,$type,$startDate,$endDate,$nextEventDate,$notes,$vetName,$vetContact);
    $stmt->execute();
    $message="Health record for Tag $tagIdH added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Health Record</title>
<style>
body{font-family:Arial,sans-serif;background:#f2f2f2;padding:20px;}
.container{max-width:500px;margin:30px auto;background:white;padding:20px;border-radius:6px;}
input,select,textarea{width:100%;padding:8px;margin:5px 0 15px 0;border:1px solid #ccc;border-radius:4px;}
button{padding:10px 15px;background:#4CAF50;color:white;border:none;border-radius:4px;cursor:pointer;}
button:hover{background:#45a049;}
.success{color:green;font-weight:bold;}
a.back{display:block;margin-top:15px;color:#007BFF;text-decoration:none;}
a.back:hover{text-decoration:underline;}
</style>
</head>
<body>
<div class="container">
<h2>Add Health Record</h2>
<?php if(isset($message)) echo "<p class='success'>$message</p>"; ?>
<form method="POST">
    <label>Tag ID</label><input type="text" name="tagIdH" required>
    <label>Type</label><input type="text" name="type" required>
    <label>Start Date</label><input type="date" name="startDate" required>
    <label>End Date</label><input type="date" name="endDate">
    <label>Next Event Date</label><input type="date" name="nextEventDate">
    <label>Notes</label><textarea name="notes"></textarea>
    <label>Vet Name</label><input type="text" name="vetName">
    <label>Vet Contact</label><input type="text" name="vetContact">
    <button type="submit" name="insertHealth">Add Record</button>
</form>
<a class="back" href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>